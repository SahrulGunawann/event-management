<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteIntegrationConfigUpdatedMetadata extends \Google\Collection
{
  protected $collection_key = 'mutations';
  protected $initiatorIdType = AppsDynamiteUserId::class;
  protected $initiatorIdDataType = '';
  protected $mutationsType = AppsDynamiteIntegrationConfigMutation::class;
  protected $mutationsDataType = 'array';

  
  public function setInitiatorId(AppsDynamiteUserId $initiatorId)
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


class_alias(AppsDynamiteIntegrationConfigUpdatedMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteIntegrationConfigUpdatedMetadata');
