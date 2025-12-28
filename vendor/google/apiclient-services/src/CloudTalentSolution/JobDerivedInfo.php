<?php


namespace Google\Service\CloudTalentSolution;

class JobDerivedInfo extends \Google\Collection
{
  protected $collection_key = 'locations';
  
  public $jobCategories;
  protected $locationsType = Location::class;
  protected $locationsDataType = 'array';

  
  public function setJobCategories($jobCategories)
  {
    $this->jobCategories = $jobCategories;
  }
  
  public function getJobCategories()
  {
    return $this->jobCategories;
  }
  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
}


class_alias(JobDerivedInfo::class, 'Google_Service_CloudTalentSolution_JobDerivedInfo');
