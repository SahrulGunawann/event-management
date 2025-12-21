<?php


namespace Google\Service\Logging;

class OpsAnalyticsQuery extends \Google\Model
{
  
  public $sqlQueryText;

  
  public function setSqlQueryText($sqlQueryText)
  {
    $this->sqlQueryText = $sqlQueryText;
  }
  
  public function getSqlQueryText()
  {
    return $this->sqlQueryText;
  }
}


class_alias(OpsAnalyticsQuery::class, 'Google_Service_Logging_OpsAnalyticsQuery');
