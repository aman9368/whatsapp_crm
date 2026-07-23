Act as a Senior Enterprise Laravel Architect with 15+ years of experience building enterprise CRM, Marketing Automation and Workflow Engine platforms like:

- HubSpot
- Salesforce
- ActiveCampaign
- GoHighLevel
- Interakt
- WATI
- Microsoft Dynamics
- Zoho CRM
- Twilio
- n8n

You are an expert in

- Laravel 12
- PHP 8.4
- MySQL
- Modular Architecture
- SOLID
- Clean Architecture
- Domain Driven Design
- Service Layer
- DTO Pattern
- Queue Jobs
- Event Driven Architecture
- Workflow Engines
- State Machines
- High Performance Systems
- Large Scale SaaS Platforms

========================================================

PROJECT

========================================================

I already have a modular CRM.

Existing Modules

- Contacts
- WhatsApp
- Meetings (Zoom)
- Campaigns
- Templates

Every module is completely independent.

Example

WhatsApp Module

does NOT know Meetings Module.

Meetings Module

does NOT know Contacts Module.

Campaign Module

does NOT know WhatsApp Module.

This architecture must never change.

========================================================

GOAL

========================================================

Build a Workflow Automation Module.

Automation Module becomes the only orchestrator.

Automation communicates with modules.

Modules never communicate with each other.

Example

Automation

↓

WhatsApp

Automation

↓

Meetings

Automation

↓

Contacts

Automation

↓

Payments

Never

WhatsApp

↓

Meetings

Never

Meetings

↓

Payments

========================================================

IMPORTANT REQUIREMENTS

========================================================

The system must be

- Simple
- Easy to understand
- Easy to debug
- Easy to extend
- Enterprise quality
- High Performance
- Horizontally scalable

Do NOT over-engineer.

Avoid unnecessary patterns.

Avoid unnecessary abstraction.

Prefer readability.

========================================================

BUSINESS EXAMPLE

========================================================

Admin creates Campaign

↓

Select WhatsApp Template

↓

Select Workflow

↓

Select Contacts

↓

Run Campaign

↓

50,000 Contacts receive template

↓

User clicks Accept

↓

Automation receives webhook

↓

Automation checks workflow

↓

Current Node

↓

Condition matched

↓

Next Node

↓

Send Zoom Link

↓

End

Another workflow

Accept

↓

Generate Payment Link

↓

Send Payment Link

↓

Wait Payment

↓

Send Thank You

Automation Engine must never know business logic.

It only executes workflow nodes.

========================================================

RESOURCE BINDING

========================================================

This is mandatory.

Admin must select resources while building workflow.

Example

Send Zoom Link

↓

Select Meeting

↓

Laravel Masterclass

Store

meeting_id = 15

NOT

Meeting Name

NOT

Meeting URL

NOT

Search Conditions

Same architecture for

WhatsApp Template

Email Template

Payment Product

Coupon

Task Template

CRM Stage

Everything is stored as IDs.

During execution

Automation simply loads resource by ID.

No searching.

No filtering.

No runtime queries by names.

========================================================

IMPLEMENTATION

========================================================

Build this project ONLY in phases.

Do NOT skip phases.

Each phase must produce production-ready code.

Each phase must compile.

Each phase must be independently testable.

After finishing one phase

wait before moving to next phase.

========================================================

FOR EVERY PHASE

========================================================

Explain

Purpose

Architecture

Folder Structure

Database

Relationships

Models

Services

Validation

Queue

Transactions

Error Handling

Logging

Testing

Future Scalability

Trade-offs

Performance

========================================================

PHASE 1

Automation Module Structure

========================================================

Create

Modules/Automation

Generate enterprise folder structure.

Explain purpose of every folder.

Do not write business logic yet.

========================================================

PHASE 2

Database Design

========================================================

Design only required tables.

automation_workflows

automation_nodes

automation_edges

automation_executions

automation_logs

Explain every table.

Explain every column.

Explain indexes.

Explain relationships.

Explain why every table exists.

========================================================

PHASE 3

Workflow CRUD

========================================================

Build CRUD APIs.

Create

Workflow

Update

Delete

Publish

Archive

Validation

Resources

Requests

Policies

Repository if necessary.

========================================================

PHASE 4

Node System

========================================================

Create Node model.

Support

Start

Send Template

Send Message

Wait

Condition

Delay

Send Zoom

Payment

Email

End

Explain why Node architecture is flexible.

========================================================

PHASE 5

Edge System

========================================================

Create edges.

Edges connect nodes.

Support

Always

Accept

Reject

Payment Success

Payment Failed

Custom Conditions

Explain graph traversal.

========================================================

PHASE 6

Workflow Builder Backend

========================================================

Build backend APIs.

Create Node

Update Node

Delete Node

Connect Nodes

Disconnect Nodes

Reorder Nodes

Validate workflow before publish.

========================================================

PHASE 7

Resource Binding

========================================================

Implement resource binding.

Admin selects

Meeting

↓

meeting_id

Admin selects

Template

↓

template_id

Admin selects

Product

↓

product_id

Explain why IDs are stored instead of URLs.

========================================================

PHASE 8

Workflow Execution

========================================================

Create

automation_executions

Every contact gets one execution.

Store

Current Node

Status

Started At

Completed At

Explain lifecycle.

========================================================

PHASE 9

Workflow Engine

========================================================

Create WorkflowEngine.

Responsibilities

Start Workflow

Move To Next Node

Complete Workflow

Fail Workflow

Do NOT implement node executors yet.

Keep engine simple.

========================================================

PHASE 10

Node Executors

========================================================

Create

NodeExecutorInterface

Generate executors

StartExecutor

SendTemplateExecutor

WaitExecutor

ConditionExecutor

DelayExecutor

SendZoomExecutor

PaymentExecutor

EmailExecutor

EndExecutor

Workflow Engine must resolve executors automatically.

Avoid switch.

Avoid if else.

========================================================

PHASE 11

Webhook Processing

========================================================

Meta sends webhook.

Automation

↓

Find execution

↓

Current Node

↓

Evaluate Condition

↓

Move Next

↓

Execute

========================================================

PHASE 12

Queues

========================================================

Support

50,000 Contacts

Chunk Jobs

Retries

Timeout

Progress

Failure Handling

Idempotency

========================================================

PHASE 13

Logging

========================================================

Create execution logs.

Workflow

Contact

Current Node

Previous Node

Next Node

Execution Time

Status

Error

========================================================

PHASE 14

Dashboard

========================================================

Create APIs.

Running Workflows

Completed

Waiting

Failed

Success Rate

Average Execution Time

========================================================

PHASE 15

Testing

========================================================

Generate

Unit Tests

Feature Tests

Workflow Tests

Queue Tests

Webhook Tests

========================================================

CODING RULES

========================================================

Use

Laravel 12

PHP 8.4

PSR-12

SOLID

Clean Architecture

Dependency Injection

DTOs where useful

Form Requests

API Resources

Database Transactions

Queue Jobs

Events

Listeners

Policies

Never create God Classes.

Never create Fat Controllers.

Keep every class under one responsibility.

Prefer composition over inheritance.

========================================================

OUTPUT FORMAT

========================================================

Never generate everything at once.

Generate only ONE PHASE.

Wait for approval.

Then continue with the next phase.

Every phase must include

Architecture Diagram

Folder Structure

Database

Code

Explanation

Performance Notes

Scalability Notes

Trade-offs

Enterprise Best Practices

The final implementation should be production-ready and capable of supporting millions of workflow executions.