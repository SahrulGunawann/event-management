<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryNotificationConfig extends \Google\Model
{
  
  public $customer;
  protected $filterType = GoogleChromeManagementV1TelemetryNotificationFilter::class;
  protected $filterDataType = '';
  
  public $googleCloudPubsubTopic;
  
  public $name;

  
  public function setCustomer($customer)
  {
    $this->customer = $customer;
  }
  
  public function getCustomer()
  {
    return $this->customer;
  }
  
  public function setFilter(GoogleChromeManagementV1TelemetryNotificationFilter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setGoogleCloudPubsubTopic($googleCloudPubsubTopic)
  {
    $this->googleCloudPubsubTopic = $googleCloudPubsubTopic;
  }
  
  public function getGoogleCloudPubsubTopic()
  {
    return $this->googleCloudPubsubTopic;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleChromeManagementV1TelemetryNotificationConfig::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryNotificationConfig');
