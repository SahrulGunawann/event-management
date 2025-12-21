<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListDeveloperSubscriptionsResponse extends \Google\Collection
{
  protected $collection_key = 'developerSubscriptions';
  protected $developerSubscriptionsType = GoogleCloudApigeeV1DeveloperSubscription::class;
  protected $developerSubscriptionsDataType = 'array';
  
  public $nextStartKey;

  
  public function setDeveloperSubscriptions($developerSubscriptions)
  {
    $this->developerSubscriptions = $developerSubscriptions;
  }
  
  public function getDeveloperSubscriptions()
  {
    return $this->developerSubscriptions;
  }
  
  public function setNextStartKey($nextStartKey)
  {
    $this->nextStartKey = $nextStartKey;
  }
  
  public function getNextStartKey()
  {
    return $this->nextStartKey;
  }
}


class_alias(GoogleCloudApigeeV1ListDeveloperSubscriptionsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListDeveloperSubscriptionsResponse');
