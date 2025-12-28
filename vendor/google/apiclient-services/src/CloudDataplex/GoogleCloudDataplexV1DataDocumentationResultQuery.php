<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataDocumentationResultQuery extends \Google\Model
{
  
  public $description;
  
  public $sql;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setSql($sql)
  {
    $this->sql = $sql;
  }
  
  public function getSql()
  {
    return $this->sql;
  }
}


class_alias(GoogleCloudDataplexV1DataDocumentationResultQuery::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataDocumentationResultQuery');
