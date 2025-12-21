<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2KindExpression extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GooglePrivacyDlpV2KindExpression::class, 'Google_Service_DLP_GooglePrivacyDlpV2KindExpression');
