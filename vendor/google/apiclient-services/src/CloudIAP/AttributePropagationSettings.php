<?php


namespace Google\Service\CloudIAP;

class AttributePropagationSettings extends \Google\Collection
{
  protected $collection_key = 'outputCredentials';
  
  public $enable;
  
  public $expression;
  
  public $outputCredentials;

  
  public function setEnable($enable)
  {
    $this->enable = $enable;
  }
  
  public function getEnable()
  {
    return $this->enable;
  }
  
  public function setExpression($expression)
  {
    $this->expression = $expression;
  }
  
  public function getExpression()
  {
    return $this->expression;
  }
  
  public function setOutputCredentials($outputCredentials)
  {
    $this->outputCredentials = $outputCredentials;
  }
  
  public function getOutputCredentials()
  {
    return $this->outputCredentials;
  }
}


class_alias(AttributePropagationSettings::class, 'Google_Service_CloudIAP_AttributePropagationSettings');
