<?php


namespace Google\Service\DataFusion;

class ListDnsPeeringsResponse extends \Google\Collection
{
  protected $collection_key = 'dnsPeerings';
  protected $dnsPeeringsType = DnsPeering::class;
  protected $dnsPeeringsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDnsPeerings($dnsPeerings)
  {
    $this->dnsPeerings = $dnsPeerings;
  }
  
  public function getDnsPeerings()
  {
    return $this->dnsPeerings;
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


class_alias(ListDnsPeeringsResponse::class, 'Google_Service_DataFusion_ListDnsPeeringsResponse');
