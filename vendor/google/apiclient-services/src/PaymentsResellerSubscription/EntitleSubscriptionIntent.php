<?php


namespace Google\Service\PaymentsResellerSubscription;

class EntitleSubscriptionIntent extends \Google\Model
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


class_alias(EntitleSubscriptionIntent::class, 'Google_Service_PaymentsResellerSubscription_EntitleSubscriptionIntent');
