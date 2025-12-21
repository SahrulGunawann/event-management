<?php


namespace Google\Service\CloudSearch;

class IntegrationConfigUpdatedMetadata extends \Google\Collection
{
  protected $collection_key = 'mutations';
  protected $initiatorIdType = UserId::class;
  protected $initiatorIdDataType = '';
  protected $mutationsType = IntegrationConfigMutation::class;
  protected $mutationsDataType = 'array';

  
  public function setInitiatorId(UserId $initiatorId)
  {
    $this->initiatorId = $initiatorId;
  }
  
  public function getInitiatorId()
  {
    return $this->initiatorId;
  }
  
  public function setMutations($mutations)
  {
    $this->mutations = $mutations;
  }
  
  public function getMutations()
  {
    return $this->mutations;
  }
}


class_alias(IntegrationConfigUpdatedMetadata::class, 'Google_Service_CloudSearch_IntegrationConfigUpdatedMetadata');
