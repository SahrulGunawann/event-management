<?php


namespace Google\Service\CustomSearchAPI;

class SearchSpelling extends \Google\Model
{
  
  public $correctedQuery;
  
  public $htmlCorrectedQuery;

  
  public function setCorrectedQuery($correctedQuery)
  {
    $this->correctedQuery = $correctedQuery;
  }
  
  public function getCorrectedQuery()
  {
    return $this->correctedQuery;
  }
  
  public function setHtmlCorrectedQuery($htmlCorrectedQuery)
  {
    $this->htmlCorrectedQuery = $htmlCorrectedQuery;
  }
  
  public function getHtmlCorrectedQuery()
  {
    return $this->htmlCorrectedQuery;
  }
}


class_alias(SearchSpelling::class, 'Google_Service_CustomSearchAPI_SearchSpelling');
