<?php


namespace Google\Service\AndroidManagement;

class ClearAppsDataStatus extends \Google\Model
{
  protected $resultsType = PerAppResult::class;
  protected $resultsDataType = 'map';

  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
}


class_alias(ClearAppsDataStatus::class, 'Google_Service_AndroidManagement_ClearAppsDataStatus');
