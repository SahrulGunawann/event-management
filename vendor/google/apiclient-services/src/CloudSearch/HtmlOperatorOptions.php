<?php


namespace Google\Service\CloudSearch;

class HtmlOperatorOptions extends \Google\Model
{
  
  public $operatorName;

  
  public function setOperatorName($operatorName)
  {
    $this->operatorName = $operatorName;
  }
  
  public function getOperatorName()
  {
    return $this->operatorName;
  }
}


class_alias(HtmlOperatorOptions::class, 'Google_Service_CloudSearch_HtmlOperatorOptions');
