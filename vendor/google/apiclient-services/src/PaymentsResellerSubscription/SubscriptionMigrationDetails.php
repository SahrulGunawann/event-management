<?php


namespace Google\Service\PaymentsResellerSubscription;

class SubscriptionMigrationDetails extends \Google\Model
{
  
  public $migratedSubscriptionId;

  
  public function setMigratedSubscriptionId($migratedSubscriptionId)
  {
    $this->migratedSubscriptionId = $migratedSubscriptionId;
  }
  
  public function getMigratedSubscriptionId()
  {
    return $this->migratedSubscriptionId;
  }
}


class_alias(SubscriptionMigrationDetails::class, 'Google_Service_PaymentsResellerSubscription_SubscriptionMigrationDetails');
