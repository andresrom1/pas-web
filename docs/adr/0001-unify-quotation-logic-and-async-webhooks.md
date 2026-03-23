# ADR 0001: Unification of Quotation Logic and Asynchronous Webhooks

## Status
Accepted

## Context
The `pas-web` system handles quotations through two main entry points:
1.  **API (`Api\QuotationController`)**: Used by the Flutter mobile application.
2.  **Web (`QuotationWebController`)**: Used by the Inertia-based web interface via deep links.

Initially, business logic (saving quotations, updating metrics, calculating ratings) was duplicated across both controllers. Furthermore, webhook notifications to the AI Agent (`workflow-assistant`) were handled synchronously, creating a potential point of failure if the external service was slow or down.

## Decision
We decided to:
1.  Extract all core business logic into a dedicated **`QuotationService`**.
2.  Implement a **`QuotationRepository`** to handle all database persistence (quotations, statuses) within transactions, separating data access from business logic.
3.  Implement **Constructor Dependency Injection** in controllers and services to access their dependencies, following the "Thin Controller" and "Single Responsibility" principles.
4.  Offload the webhook notification to an asynchronous **Queue Job (`NotifyExternalBackendJob`)** to improve system resilience and response times.

## Consequences
- **Maintainability**: Business rules are defined in a single place (`QuotationService`). Changes to how ratings or metrics are calculated affect both Mobile and Web flows automatically.
- **Reliability**: Webhook failures no longer prevent the PAS from successfully submitting a quotation. The job can be retried automatically by the Laravel queue worker.
- **Performance**: PAS users receive a faster response as the controller doesn't wait for the external HTTP request to complete.
- **Dependency**: A queue worker (`php artisan queue:work`) is now required for the AI Agent to receive updates in real-time.

## Alternatives Considered
- **Directing Web to API**: We could have made the Web UI call the API endpoints, but maintaining separate controllers for different response types (Inertia Redirect vs. JSON) is more standard in Laravel and preserves clean navigation flows in the web app.
- **Synchronous Service Calls**: Keeping the webhook in the service but synchronous would still leave the system vulnerable to external latency.
