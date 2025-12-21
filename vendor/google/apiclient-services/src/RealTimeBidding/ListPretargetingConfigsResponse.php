<?php


namespace Google\Service\RealTimeBidding;

class ListPretargetingConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'pretargetingConfigs';
  
  public $nextPageToken;
  protected $pretargetingConfigsType = PretargetingConfig::class;
  protected $pretargetingConfigsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPretargetingConfigs($pretargetingConfigs)
  {
    $this->pretargetingConfigs = $pretargetingConfigs;
  }
  
  public function getPretargetingConfigs()
  {
    return $this->pretargetingConfigs;
  }
}


class_alias(ListPretargetingConfigsResponse::class, 'Google_Service_RealTimeBidding_ListPretargetingConfigsResponse');
