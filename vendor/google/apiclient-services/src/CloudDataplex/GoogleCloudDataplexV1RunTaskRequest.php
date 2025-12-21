<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1RunTaskRequest extends \Google\Model
{
  
  public $args;
  
  public $labels;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
}


class_alias(GoogleCloudDataplexV1RunTaskRequest::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1RunTaskRequest');
