<?php


namespace Google\Service\AdExchangeBuyerII;

class ListDealAssociationsResponse extends \Google\Collection
{
  protected $collection_key = 'associations';
  protected $associationsType = CreativeDealAssociation::class;
  protected $associationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAssociations($associations)
  {
    $this->associations = $associations;
  }
  
  public function getAssociations()
  {
    return $this->associations;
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


class_alias(ListDealAssociationsResponse::class, 'Google_Service_AdExchangeBuyerII_ListDealAssociationsResponse');
