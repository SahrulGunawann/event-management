<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1GovernanceEvent extends \Google\Model
{
  
  public const EVENT_TYPE_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_RESOURCE_IAM_POLICY_UPDATE = 'RESOURCE_IAM_POLICY_UPDATE';
  
  public const EVENT_TYPE_BIGQUERY_TABLE_CREATE = 'BIGQUERY_TABLE_CREATE';
  
  public const EVENT_TYPE_BIGQUERY_TABLE_UPDATE = 'BIGQUERY_TABLE_UPDATE';
  
  public const EVENT_TYPE_BIGQUERY_TABLE_DELETE = 'BIGQUERY_TABLE_DELETE';
  
  public const EVENT_TYPE_BIGQUERY_CONNECTION_CREATE = 'BIGQUERY_CONNECTION_CREATE';
  
  public const EVENT_TYPE_BIGQUERY_CONNECTION_UPDATE = 'BIGQUERY_CONNECTION_UPDATE';
  
  public const EVENT_TYPE_BIGQUERY_CONNECTION_DELETE = 'BIGQUERY_CONNECTION_DELETE';
  
  public const EVENT_TYPE_BIGQUERY_TAXONOMY_CREATE = 'BIGQUERY_TAXONOMY_CREATE';
  
  public const EVENT_TYPE_BIGQUERY_POLICY_TAG_CREATE = 'BIGQUERY_POLICY_TAG_CREATE';
  
  public const EVENT_TYPE_BIGQUERY_POLICY_TAG_DELETE = 'BIGQUERY_POLICY_TAG_DELETE';
  
  public const EVENT_TYPE_BIGQUERY_POLICY_TAG_SET_IAM_POLICY = 'BIGQUERY_POLICY_TAG_SET_IAM_POLICY';
  
  public const EVENT_TYPE_ACCESS_POLICY_UPDATE = 'ACCESS_POLICY_UPDATE';
  
  public const EVENT_TYPE_GOVERNANCE_RULE_MATCHED_RESOURCES = 'GOVERNANCE_RULE_MATCHED_RESOURCES';
  
  public const EVENT_TYPE_GOVERNANCE_RULE_SEARCH_LIMIT_EXCEEDS = 'GOVERNANCE_RULE_SEARCH_LIMIT_EXCEEDS';
  
  public const EVENT_TYPE_GOVERNANCE_RULE_ERRORS = 'GOVERNANCE_RULE_ERRORS';
  
  public const EVENT_TYPE_GOVERNANCE_RULE_PROCESSING = 'GOVERNANCE_RULE_PROCESSING';
  protected $entityType = GoogleCloudDataplexV1GovernanceEventEntity::class;
  protected $entityDataType = '';
  
  public $eventType;
  
  public $message;

  
  public function setEntity(GoogleCloudDataplexV1GovernanceEventEntity $entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(GoogleCloudDataplexV1GovernanceEvent::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1GovernanceEvent');
