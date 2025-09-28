# Sequence Diagram

## Footer Management Sequence

```mermaid
sequenceDiagram
    participant U as User (Admin)
    participant C as Controller
    participant M as Model (Footer)
    participant DB as Database
    participant V as View (Admin Page)
    participant CC as Cache
    
    U->>C: Navigate to footer management page
    C->>CC: Check for cached footer data
    CC-->>C: Return cached data or null
    alt No cached data
        C->>DB: Query for footer record
        DB-->>M: Return footer model
    end
    C->>V: Render edit form with footer data
    V-->>U: Display footer management form
    
    U->>V: Submit updated footer data
    V->>C: POST request with form data
    C->>C: Validate form data (including URLs)
    alt Validation passes
        C->>M: Update footer record
        M->>DB: Save updated footer
        M->>CC: Invalidate footer cache
        C->>C: Process response
        C-->>U: Redirect with success message
    else Validation fails
        C-->>V: Return to form with errors
        V-->>U: Display form with error messages
    end
```

## Public View Sequence

```mermaid
sequenceDiagram
    participant V as Visitor
    participant C as PublicController
    participant M as Model (Footer)
    participant DB as Database
    participant CC as Cache
    participant T as Template (index.blade.php)
    
    V->>C: Request public page
    C->>CC: Check for cached footer data
    alt Footer data in cache
        CC-->>C: Return cached footer data
    else Footer data not in cache
        C->>DB: Query for footer record
        DB-->>M: Return footer model
        M-->>C: Footer data retrieved
        C->>CC: Cache footer data for 1 hour
    end
    C->>T: Render page with footer data
    T-->>V: Display public page with footer
```