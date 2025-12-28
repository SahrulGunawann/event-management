<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2Audience extends \Google\Collection
{
  protected $collection_key = 'genders';
  
  public $ageGroups;
  
  public $genders;

  
  public function setAgeGroups($ageGroups)
  {
    $this->ageGroups = $ageGroups;
  }
  
  public function getAgeGroups()
  {
    return $this->ageGroups;
  }
  
  public function setGenders($genders)
  {
    $this->genders = $genders;
  }
  
  public function getGenders()
  {
    return $this->genders;
  }
}


class_alias(GoogleCloudRetailV2Audience::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2Audience');
