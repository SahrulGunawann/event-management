<?php


namespace Google\Service\Gmail;

class ListSmimeInfoResponse extends \Google\Collection
{
  protected $collection_key = 'smimeInfo';
  protected $smimeInfoType = SmimeInfo::class;
  protected $smimeInfoDataType = 'array';

  
  public function setSmimeInfo($smimeInfo)
  {
    $this->smimeInfo = $smimeInfo;
  }
  
  public function getSmimeInfo()
  {
    return $this->smimeInfo;
  }
}


class_alias(ListSmimeInfoResponse::class, 'Google_Service_Gmail_ListSmimeInfoResponse');
