<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class OnPremDomainSIDDetails extends \Google\Model
{
  
  public const SID_FILTERING_STATE_SID_FILTERING_STATE_UNSPECIFIED = 'SID_FILTERING_STATE_UNSPECIFIED';
  
  public const SID_FILTERING_STATE_ENABLED = 'ENABLED';
  
  public const SID_FILTERING_STATE_DISABLED = 'DISABLED';
  
  public $name;
  
  public $sidFilteringState;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSidFilteringState($sidFilteringState)
  {
    $this->sidFilteringState = $sidFilteringState;
  }
  
  public function getSidFilteringState()
  {
    return $this->sidFilteringState;
  }
}


class_alias(OnPremDomainSIDDetails::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_OnPremDomainSIDDetails');
