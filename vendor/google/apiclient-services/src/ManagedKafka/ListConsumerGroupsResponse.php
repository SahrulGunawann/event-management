<?php


namespace Google\Service\ManagedKafka;

class ListConsumerGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'consumerGroups';
  protected $consumerGroupsType = ConsumerGroup::class;
  protected $consumerGroupsDataType = 'array';
  
  public $nextPageToken;

  
  public function setConsumerGroups($consumerGroups)
  {
    $this->consumerGroups = $consumerGroups;
  }
  
  public function getConsumerGroups()
  {
    return $this->consumerGroups;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListConsumerGroupsResponse::class, 'Google_Service_ManagedKafka_ListConsumerGroupsResponse');
