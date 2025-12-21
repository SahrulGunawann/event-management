<?php


namespace Google\Service\Baremetalsolution;

class ListLunsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $lunsType = Lun::class;
  protected $lunsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setLuns($luns)
  {
    $this->luns = $luns;
  }
  
  public function getLuns()
  {
    return $this->luns;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListLunsResponse::class, 'Google_Service_Baremetalsolution_ListLunsResponse');
