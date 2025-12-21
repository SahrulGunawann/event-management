<?php


namespace Google\Service\DisplayVideo;

class PoiSearchTerms extends \Google\Model
{
  
  public $poiQuery;

  
  public function setPoiQuery($poiQuery)
  {
    $this->poiQuery = $poiQuery;
  }
  
  public function getPoiQuery()
  {
    return $this->poiQuery;
  }
}


class_alias(PoiSearchTerms::class, 'Google_Service_DisplayVideo_PoiSearchTerms');
