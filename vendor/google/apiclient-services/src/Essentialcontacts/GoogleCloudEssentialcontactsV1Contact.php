<?php


namespace Google\Service\Essentialcontacts;

class GoogleCloudEssentialcontactsV1Contact extends \Google\Collection
{
  
  public const VALIDATION_STATE_VALIDATION_STATE_UNSPECIFIED = 'VALIDATION_STATE_UNSPECIFIED';
  
  public const VALIDATION_STATE_VALID = 'VALID';
  
  public const VALIDATION_STATE_INVALID = 'INVALID';
  protected $collection_key = 'notificationCategorySubscriptions';
  
  public $email;
  
  public $languageTag;
  
  public $name;
  
  public $notificationCategorySubscriptions;
  
  public $validateTime;
  
  public $validationState;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setLanguageTag($languageTag)
  {
    $this->languageTag = $languageTag;
  }
  
  public function getLanguageTag()
  {
    return $this->languageTag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotificationCategorySubscriptions($notificationCategorySubscriptions)
  {
    $this->notificationCategorySubscriptions = $notificationCategorySubscriptions;
  }
  
  public function getNotificationCategorySubscriptions()
  {
    return $this->notificationCategorySubscriptions;
  }
  
  public function setValidateTime($validateTime)
  {
    $this->validateTime = $validateTime;
  }
  
  public function getValidateTime()
  {
    return $this->validateTime;
  }
  
  public function setValidationState($validationState)
  {
    $this->validationState = $validationState;
  }
  
  public function getValidationState()
  {
    return $this->validationState;
  }
}


class_alias(GoogleCloudEssentialcontactsV1Contact::class, 'Google_Service_Essentialcontacts_GoogleCloudEssentialcontactsV1Contact');
