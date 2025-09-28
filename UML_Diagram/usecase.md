# Use Case Diagram

## Footer Management Use Cases

```mermaid
graph TD
    A[Admin User] --> UC1[View Footer Management Page]
    A --> UC2[Update Footer Information]
    A --> UC3[View Public Page with Updated Footer]
    
    UC1 --> |success| UC4[Display Current Footer Data]
    UC2 --> |with validation| UC5[Process Form Data]
    UC5 --> |success| UC6[Update Footer in Database]
    UC6 --> |success| UC7[Clear Footer Cache]
    UC6 --> |failure| UC8[Return Form with Errors]
    UC7 --> UC3
    UC8 --> UC2
    
    A --> UC9[View Footer on Public Site]
    UC9 --> |cached| UC10[Display Cached Footer]
    UC10 --> UC3[Refresh if Cache Updated]
```

## Use Case Details

### UC1: View Footer Management Page
- **Actor**: Admin User
- **Description**: Admin accesses the footer management interface
- **Precondition**: User is logged in with admin privileges
- **Postcondition**: Footer management form is displayed with current data

### UC2: Update Footer Information
- **Actor**: Admin User
- **Description**: Admin updates footer information including text, colors, links, etc.
- **Precondition**: User is on the footer management page
- **Postcondition**: Footer information is updated in the database

### UC3: View Public Page with Updated Footer
- **Actor**: Any visitor
- **Description**: Visitors see the updated footer information on the public website
- **Precondition**: Footer has been updated by admin
- **Postcondition**: Updated footer content is visible on the public website

### UC4: Display Current Footer Data
- **Actor**: System
- **Description**: System retrieves and displays the current footer information
- **Precondition**: Footer record exists in database
- **Postcondition**: Form is populated with current footer data

### UC5: Process Form Data
- **Actor**: System
- **Description**: System validates and processes submitted form data
- **Precondition**: Form has been submitted
- **Postcondition**: Form data is validated

### UC6: Update Footer in Database
- **Actor**: System
- **Description**: System saves the validated form data to the database
- **Precondition**: Form data has passed validation
- **Postcondition**: Footer record is updated in the database

### UC7: Clear Footer Cache
- **Actor**: System
- **Description**: System clears the cached footer data to ensure updates appear immediately
- **Precondition**: Footer record has been updated in the database
- **Postcondition**: Footer cache is invalidated

### UC8: Return Form with Errors
- **Actor**: System
- **Description**: System returns the form with validation error messages
- **Precondition**: Form validation has failed
- **Postcondition**: Form displays error messages to the user

### UC9: View Footer on Public Site
- **Actor**: Website Visitor
- **Description**: Website visitors see the footer information
- **Precondition**: Footer information exists
- **Postcondition**: Footer is displayed on the public website

### UC10: Display Cached Footer
- **Actor**: System
- **Description**: System retrieves and displays the cached footer information
- **Precondition**: Footer cache exists and has not expired
- **Postcondition**: Footer content is displayed from cache