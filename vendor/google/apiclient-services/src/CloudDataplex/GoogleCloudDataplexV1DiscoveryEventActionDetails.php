<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DiscoveryEventActionDetails extends \Google\Model
{
  
  public $issue;
  
  public $type;

  
  public function setIssue($issue)
  {
    $this->issue = $issue;
  }
  
  public function getIssue()
  {
    return $this->issue;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDataplexV1DiscoveryEventActionDetails::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DiscoveryEventActionDetails');
