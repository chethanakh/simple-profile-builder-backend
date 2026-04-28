---
description: "Use when building external API integrations, connector classes, or HTTP clients in this Laravel project. Prefer Laravel Saloon packages and follow the existing project structure and naming conventions."
name: "Laravel Saloon Integration Standards"
---
# Laravel Saloon Integration Standards

- Use Laravel Saloon for all new third-party API integrations.
- Do not introduce raw Guzzle clients, direct cURL, or ad-hoc `Http::` wrapper classes for new integrations unless explicitly requested.
- Keep integration code aligned with the existing project structure and naming style.
- Keep each integration modular: connector, request classes, and response DTOs/resources where needed.
- Keep controllers and actions thin. Put external API orchestration in dedicated integration/service classes.
- Read secrets from environment/config files. Never hardcode credentials, tokens, or base URLs.
- Add tests for integration behavior, including success and failure paths, while mocking external calls.

## Default Structure (until project-specific location is confirmed)

- Place integration classes under `app/Support/Integrations/<Provider>/`.
- Use descriptive class names such as `<Provider>Connector` and `<Action>Request`.
- Keep provider-specific logic inside its provider folder.

## Implementation Notes

- Reuse existing app patterns before introducing new abstractions.
- Prefer explicit, small request classes over one large generic request class.
- Keep mappings from external payloads to internal models centralized and testable.
