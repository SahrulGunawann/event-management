<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedMessageComponentSearchInfo extends \Google\Model
{
  
  public $matchedSearch;
  protected $titleTextWithDescriptionType = AppsDynamiteSharedTextWithDescription::class;
  protected $titleTextWithDescriptionDataType = '';

  
  public function setMatchedSearch($matchedSearch)
  {
    $this->matchedSearch = $matchedSearch;
  }
  
  public function getMatchedSearch()
  {
    return $this->matchedSearch;
  }
  
  public function setTitleTextWithDescription(AppsDynamiteSharedTextWithDescription $titleTextWithDescription)
  {
    $this->titleTextWithDescription = $titleTextWithDescription;
  }
  
  public function getTitleTextWithDescription()
  {
    return $this->titleTextWithDescription;
  }
}


class_alias(AppsDynamiteSharedMessageComponentSearchInfo::class, 'Google_Service_CloudSearch_AppsDynamiteSharedMessageComponentSearchInfo');
