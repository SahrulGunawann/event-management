<?php


namespace Google\Service\AndroidPublisher;

class SubscriptionListing extends \Google\Collection
{
  protected $collection_key = 'benefits';
  
  public $benefits;
  
  public $description;
  
  public $languageCode;
  
  public $title;

  
  public function setBenefits($benefits)
  {
    $this->benefits = $benefits;
  }
  
  public function getBenefits()
  {
    return $this->benefits;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(SubscriptionListing::class, 'Google_Service_AndroidPublisher_SubscriptionListing');
