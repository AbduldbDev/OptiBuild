# How OptiBuild Works: A Simple Guide

## Introduction

OptiBuild is a construction project risk management system. This guide explains how the system processes your requests when you use it, from the moment you click a button to when you see the result on your screen.

---

## The Big Picture: How a Request Flows

Think of OptiBuild like a restaurant:

1. **You (the customer)** place an order by clicking buttons or filling forms
2. **The waiter (Controller)** takes your order and passes it to the kitchen
3. **The chef (Service)** prepares your meal using ingredients
4. **The pantry (Model)** stores and retrieves ingredients from the database
5. **The waiter** brings your meal back to your table (shows you the result)

This is called **MVC architecture** - Model, View, Controller - plus Services for extra organization.

---

## The Four Main Components

### 1. **Routes** - The Menu

Located in: `routes/web.php`

Routes are like a menu that lists all available actions in the system. Each route connects a web address (URL) to a specific function.

**Example:**

- When you visit `/projects/create`, the system knows to show you the project creation form
- When you visit `/projects/5`, it shows details for project #5

### 2. **Controllers** - The Waiters

Located in: `app/Http/Controllers/`

Controllers receive your requests and coordinate the response. They don't do the heavy work themselves - they delegate to Services.

**What Controllers Do:**

- Receive your form submissions
- Validate basic requirements
- Call Services to do the actual work
- Decide which page to show you next
- Display success or error messages

**Example:** `ProjectController.php`

```php
// When you submit a new project form:
public function store(Store $request)
{
    // 1. Ask the Service to create the project
    $project = $this->service->create($request->validated());

    // 2. Send you to the project page with a success message
    return redirect()->route('projects.show', $project->id)
        ->with('success', 'Project created successfully!');
}
```

### 3. **Services** - The Chefs

Located in: `app/Services/`

Services contain the business logic - the actual "recipes" for how things should be done. They handle complex operations, calculations, and multiple steps.

**What Services Do:**

- Create, update, or delete data
- Perform calculations and validations
- Coordinate multiple operations together
- Keep logs of changes
- Apply business rules

**Example:** `ProjectService.php`

```php
// Creating a new project
public function create(array $data): Project
{
    // 1. Create the project in the database
    $project = Project::create($data + [
        'user_id' => Auth::id()  // Add who created it
    ]);

    // 2. Log this action for history tracking
    if ($project) {
        $this->log($project, 'created', 'Project created.');
    }

    // 3. Return the new project
    return $project;
}
```

### 4. **Models** - The Pantry & Recipes

Located in: `app/Models/`

Models represent your database tables and define how to interact with stored data. Each model corresponds to one table.

**What Models Do:**

- Define what data fields exist (name, budget, dates, etc.)
- Define relationships (a project has many risk assessments)
- Provide methods to query the database
- Handle data formatting and validation

**Example:** `Project.php`

```php
class Project extends Model
{
    // These fields can be filled when creating/updating
    protected $fillable = [
        'name',
        'project_type',
        'location',
        'total_budget',
        'start_date',
        // ... more fields
    ];

    // A project has many risk assessments
    public function assessments()
    {
        return $this->hasMany(RiskAssessment::class);
    }
}
```

---

## A Complete Example: Creating a Project

Let's follow what happens when you create a new project:

### Step 1: You Fill Out the Form

You enter:

- Project name: "New School Building"
- Location: "Laguna"
- Budget: ₱5,000,000
- Start date: January 15, 2027

### Step 2: Browser Sends Request

When you click "Create Project", your browser sends all this data to: `/projects/store`

### Step 3: Route Directs Traffic

The route file sees `/projects/store` and says: "Send this to ProjectController's store method"

### Step 4: Controller Receives Request

**ProjectController** receives your data:

```php
public function store(Store $request)
{
    // Data is automatically validated here
    // (checks if required fields are filled, dates are valid, etc.)

    // Ask the Service to create it
    $project = $this->service->create($request->validated());

    // Show success message and go to project page
    return redirect()->route('projects.show', $project->id)
        ->with('success', 'Project created successfully!');
}
```

### Step 5: Service Does the Work

**ProjectService** handles the creation:

```php
public function create(array $data): Project
{
    // Add the current user as the creator
    $project = Project::create($data + [
        'user_id' => Auth::id()
    ]);

    // Log this action in the history
    $this->log($project, 'created', 'Project created.');

    return $project;
}
```

### Step 6: Model Saves to Database

**Project Model** takes the data and:

- Validates it matches the database structure
- Saves it to the `projects` table
- Returns the new project with an ID

### Step 7: You See the Result

The Controller redirects you to the new project's page, showing:

- ✓ "Project created successfully!"
- All the project details you just entered
- Options to add risk assessments

---

## Key Concepts Explained Simply

### Request Validation

Before data reaches the Service, it's checked to ensure:

- Required fields aren't empty
- Dates are valid
- Numbers are actually numbers
- Text isn't too long

Located in: `app/Http/Requests/`

### Database Transactions

When updating a project, multiple things happen:

1. Update the project data
2. Log the changes in history
3. Track who made the change

If any step fails, **everything is rolled back** so your data stays consistent.

### Authentication

The system always knows **who** is using it:

- Each project belongs to a user
- Changes are tracked with the user's ID
- You can only see your own projects

### Relationships

Data is connected:

- A **Project** has many **Risk Assessments**
- A **User** has many **Projects**
- Each **Project History** entry belongs to one **Project**

This keeps everything organized and linked together.

---

## Common Operations

### Viewing Projects

1. You visit `/projects`
2. Controller asks Service for your projects
3. Service asks Model to get projects from database (filtered by your user ID)
4. Controller shows you the list

### Updating a Project

1. You edit project details and click "Save"
2. Controller validates your changes
3. Service compares old vs new values
4. Service saves changes and logs what changed
5. You see the updated project

### Archiving a Project

1. You click "Archive" and optionally add a reason
2. Controller asks Service to archive it
3. Service marks it as archived (keeps the data)
4. Service logs the archive action
5. Project moves to the "Archived" tab

---

## Why This Structure?

This layered approach provides several benefits:

1. **Organized**: Each component has a clear job
2. **Reusable**: Services can be used by multiple controllers
3. **Maintainable**: Easy to find and fix issues
4. **Testable**: Each part can be tested independently
5. **Scalable**: Easy to add new features without breaking existing ones

---

## Summary

When you use OptiBuild:

1. **Routes** match your URL to the right Controller
2. **Controllers** coordinate the request and response
3. **Services** perform the business logic and operations
4. **Models** interact with the database
5. **Views** show you the results (HTML pages)

Everything works together to give you a smooth, reliable experience managing your construction projects and assessing risks.
