/// <reference types="vite/client" />
/// <reference types="vitest/globals" />

// Type definitions for Vite environment variables
interface ImportMetaEnv {
  readonly VITE_APP_NAME: string;
  readonly VITE_APP_URL: string;
  readonly VITE_API_URL: string;
  readonly VITE_PUSHER_APP_KEY: string;
  readonly VITE_PUSHER_APP_CLUSTER: string;
  readonly VITE_SENTRY_DSN: string;
}

interface ImportMeta {
  readonly env: ImportMetaEnv;
}

// Global type declarations
declare global {
  interface Window {
    axios: any;
    Laravel: {
      csrfToken: string;
      url: string;
      [key: string]: any;
    };
  }
}

// Module declarations for imports
declare module "*.vue" {
  import type { DefineComponent } from "vue";
  const component: DefineComponent<{}, {}, any>;
  export default component;
}

declare module "*.blade.php";
declare module "*.css";
declare module "*.scss";

// Testing utilities types
declare namespace Vi {
  interface JestAssertion<T = any> {
    toBeInTheDocument(): void;
    toBeVisible(): void;
    toHaveTextContent(text: string): void;
    toHaveAttribute(attr: string, value?: string): void;
    toBeDisabled(): void;
    toBeEnabled(): void;
    toHaveClass(className: string): void;
  }
}

export {};
