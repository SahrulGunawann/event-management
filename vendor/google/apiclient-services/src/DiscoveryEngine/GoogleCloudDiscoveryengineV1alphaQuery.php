<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaQuery extends \Google\Model
{
  
  public $queryId;
  
  public $text;

  
  public function setQueryId($queryId)
  {
    $this->queryId = $queryId;
  }
  
  public function getQueryId()
  {
    return $this->queryId;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaQuery::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaQuery');
