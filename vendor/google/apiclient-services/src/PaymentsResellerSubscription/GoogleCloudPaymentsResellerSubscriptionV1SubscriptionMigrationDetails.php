<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1SubscriptionMigrationDetails extends \Google\Model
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


class_alias(GoogleCloudPaymentsResellerSubscriptionV1SubscriptionMigrationDetails::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1SubscriptionMigrationDetails');
