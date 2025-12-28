<?php


namespace Google\Service\NetworkServices;

class ExtensionChainMatchCondition extends \Google\Model
{
  
  public $celExpression;

  
  public function setCelExpression($celExpression)
  {
    $this->celExpression = $celExpression;
  }
  
  public function getCelExpression()
  {
    return $this->celExpression;
  }
}


class_alias(ExtensionChainMatchCondition::class, 'Google_Service_NetworkServices_ExtensionChainMatchCondition');
