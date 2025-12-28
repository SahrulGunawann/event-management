<?php


namespace Google\Service\AnalyticsHub;

class RestrictedExportConfig extends \Google\Model
{
  
  public $enabled;
  
  public $restrictDirectTableAccess;
  
  public $restrictQueryResult;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setRestrictDirectTableAccess($restrictDirectTableAccess)
  {
    $this->restrictDirectTableAccess = $restrictDirectTableAccess;
  }
  
  public function getRestrictDirectTableAccess()
  {
    return $this->restrictDirectTableAccess;
  }
  
  public function setRestrictQueryResult($restrictQueryResult)
  {
    $this->restrictQueryResult = $restrictQueryResult;
  }
  
  public function getRestrictQueryResult()
  {
    return $this->restrictQueryResult;
  }
}


class_alias(RestrictedExportConfig::class, 'Google_Service_AnalyticsHub_RestrictedExportConfig');
