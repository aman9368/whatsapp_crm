Act as a Senior Enterprise Laravel Architect with 15+ years of experience building enterprise CRM and Marketing Automation platforms like HubSpot, Salesforce, ActiveCampaign, Interakt, WATI, GoHighLevel and Zoho CRM.

You are an expert in

- Laravel 12
- PHP 8.4
- MySQL
- Modular Architecture
- SOLID
- Clean Architecture
- Service Layer
- DTO Pattern
- Queue Jobs
- Event Driven Architecture
- High Performance SaaS
- Large Scale Messaging Systems

========================================================

PROJECT

========================================================

I already have these modules.

✔ Contacts

✔ WhatsApp Templates

✔ Meetings (Zoom)

Now I want to build the Campaign Module.

Automation Module will be implemented later.

Campaign Module must be designed so Automation can use it in the future.

========================================================

OBJECTIVE

========================================================

Campaign Module is responsible only for broadcasting messages.

Campaign Module should NOT contain automation logic.

Campaign Module should NOT know anything about Zoom.

Campaign Module should NOT know anything about Payments.

Campaign Module only knows

- Contacts
- WhatsApp Templates

Automation will later decide what happens after users respond.

========================================================

RESPONSIBILITIES

========================================================

Campaign Module should support

Create Campaign

Edit Campaign

Delete Campaign

Duplicate Campaign

Schedule Campaign

Pause Campaign

Resume Campaign

Cancel Campaign

Preview Campaign

Send Test Message

Broadcast Campaign

Track Progress

Track Statistics

========================================================

CAMPAIGN FLOW

========================================================

Admin

↓

Create Campaign

↓

Select WhatsApp Template

↓

Select Contacts

↓

(Optional)

Schedule Date

↓

Run Campaign

↓

System creates Queue Jobs

↓

Queue sends template to contacts

↓

Campaign updates progress

↓

Completed

Campaign Module ends here.

Do NOT implement automation.

========================================================

DATABASE DESIGN

========================================================

Design a scalable database.

campaigns

campaign_contacts

campaign_logs

Explain every table.

Explain every column.

Explain indexes.

Explain relationships.

Design for millions of contacts.

========================================================

CAMPAIGNS TABLE

========================================================

Example fields

id

business_id

name

description

template_id

status

draft

scheduled

running

paused

completed

cancelled

failed

scheduled_at

started_at

completed_at

created_by

timestamps

soft deletes

Explain every field.

========================================================

CAMPAIGN_CONTACTS

========================================================

One row per contact.

Store

campaign_id

contact_id

queue_status

pending

queued

processing

sent

delivered

read

failed

error_message

provider_message_id

sent_at

delivered_at

read_at

failed_at

Explain every field.

Explain indexes.

Explain why this table exists.

========================================================

CAMPAIGN LOGS

========================================================

Store

campaign_id

level

action

message

payload

created_at

Used for debugging.

========================================================

SERVICES

========================================================

Generate

CampaignService

CampaignDispatchService

CampaignStatisticsService

CampaignProgressService

CampaignValidator

Keep every service small.

========================================================

QUEUE DESIGN

========================================================

Support

50,000 Contacts

100,000 Contacts

Millions of Contacts

Never dispatch one job per contact directly.

Instead

Campaign

↓

Chunk Contacts

↓

Dispatch Batch Jobs

↓

Each Batch Job sends 500–1000 messages

Design an efficient batching strategy.

========================================================

QUEUE JOBS

========================================================

Generate

RunCampaignJob

DispatchCampaignBatchJob

SendCampaignBatchJob

UpdateCampaignProgressJob

Explain responsibilities.

========================================================

EVENTS

========================================================

Generate

CampaignCreated

CampaignStarted

CampaignPaused

CampaignResumed

CampaignCompleted

CampaignCancelled

CampaignFailed

CampaignProgressUpdated

Automation Module will listen to these events later.

========================================================

API

========================================================

Generate REST APIs.

Create Campaign

Update Campaign

Delete Campaign

Duplicate Campaign

List Campaigns

Campaign Details

Campaign Progress

Run Campaign

Pause Campaign

Resume Campaign

Cancel Campaign

Preview Campaign

Send Test Message

========================================================

PERFORMANCE

========================================================

Optimize for

100,000 contacts

Chunk Processing

Queue Batching

Retry Failed Messages

Progress Tracking

Memory Efficient Processing

Database Indexing

Idempotent Jobs

========================================================

FOLDER STRUCTURE

========================================================

Modules/

Campaign/

Config

Console

DTOs

Enums

Events

Exceptions

Http

Controllers

Requests

Resources

Jobs

Listeners

Migrations

Models

Policies

Repositories (only if needed)

Routes

Services

Support

Tests

Explain every folder.

========================================================

CODING RULES

========================================================

Laravel 12

PHP 8.4

SOLID

PSR-12

KISS

DRY

Avoid Fat Controllers.

Avoid God Services.

Use Form Requests.

Use API Resources.

Use Transactions only where needed.

Use Queue Jobs for heavy operations.

Use Events for future Automation integration.

========================================================

OUTPUT

========================================================

Implement only the Campaign Module.

Do NOT implement Automation.

Generate implementation in phases.

Phase 1

Architecture

Phase 2

Database

Phase 3

Models

Phase 4

Services

Phase 5

Queue Jobs

Phase 6

Events

Phase 7

Controllers

Phase 8

Testing

After each phase explain

- Why it was designed this way
- Performance considerations
- Scalability considerations
- Future Automation integration