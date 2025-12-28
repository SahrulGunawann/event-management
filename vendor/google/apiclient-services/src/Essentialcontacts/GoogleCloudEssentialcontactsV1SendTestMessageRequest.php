<?php


namespace Google\Service\Essentialcontacts;

class GoogleCloudEssentialcontactsV1SendTestMessageRequest extends \Google\Collection
{
  
  public const NOTIFICATION_CATEGORY_NOTIFICATION_CATEGORY_UNSPECIFIED = 'NOTIFICATION_CATEGORY_UNSPECIFIED';
  
  public const NOTIFICATION_CATEGORY_ALL = 'ALL';
  
  public const NOTIFICATION_CATEGORY_SUSPENSION = 'SUSPENSION';
  
  public const NOTIFICATION_CATEGORY_SECURITY = 'SECURITY';
  
  public const NOTIFICATION_CATEGORY_TECHNICAL = 'TECHNICAL';
  
  public const NOTIFICATION_CATEGORY_BILLING = 'BILLING';
  
  public const NOTIFICATION_CATEGORY_LEGAL = 'LEGAL';
  
  public const NOTIFICATION_CATEGORY_PRODUCT_UPDATES = 'PRODUCT_UPDATES';
  
  public const NOTIFICATION_CATEGORY_TECHNICAL_INCIDENTS = 'TECHNICAL_INCIDENTS';
  protected $collection_key = 'contacts';
  
  public $contacts;
  
  public $notificationCategory;

  
  public function setContacts($contacts)
  {
    $this->contacts = $contacts;
  }
  
  public function getContacts()
  {
    return $this->contacts;
  }
  
  public function setNotificationCategory($notificationCategory)
  {
    $this->notificationCategory = $notificationCategory;
  }
  
  public function getNotificationCategory()
  {
    return $this->notificationCategory;
  }
}


class_alias(GoogleCloudEssentialcontactsV1SendTestMessageRequest::class, 'Google_Service_Essentialcontacts_GoogleCloudEssentialcontactsV1SendTestMessageRequest');
