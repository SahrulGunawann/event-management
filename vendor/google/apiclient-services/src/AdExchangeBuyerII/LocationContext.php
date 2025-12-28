<?php


namespace Google\Service\AdExchangeBuyerII;

class LocationContext extends \Google\Collection
{
  protected $collection_key = 'geoCriteriaIds';
  
  public $geoCriteriaIds;

  
  public function setGeoCriteriaIds($geoCriteriaIds)
  {
    $this->geoCriteriaIds = $geoCriteriaIds;
  }
  
  public function getGeoCriteriaIds()
  {
    return $this->geoCriteriaIds;
  }
}


class_alias(LocationContext::class, 'Google_Service_AdExchangeBuyerII_LocationContext');
