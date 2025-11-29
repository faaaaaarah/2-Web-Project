```mermaid
graph TB
    A[Sports Management System] --> B[app]
    A --> C[config]
    A --> D[public]
    
    B --> E[controllers]
    B --> F[models]
    B --> G[views]
    
    G --> H[front]
    G --> I[back]
    G --> J[partials]
    
    D --> K[css]
    D --> L[js]
    
    E --> M[Controller.php]
    E --> N[UserController.php]
    E --> O[SportActivityController.php]
    E --> P[RegistrationController.php]
    
    F --> Q[Model.php]
    F --> R[User.php]
    F --> S[SportActivity.php]
    F --> T[Registration.php]
    
    C --> U[database.php]
    
    A --> V[index.php]
    A --> W[.htaccess]
    A --> X[sports_management.sql]
```