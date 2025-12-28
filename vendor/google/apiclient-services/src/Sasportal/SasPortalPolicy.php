<?php


namespace Google\Service\Sasportal;

class SasPortalPolicy extends \Google\Collection
{
  protected $collection_key = 'assignments';
  protected $assignmentsType = SasPortalAssignment::class;
  protected $assignmentsDataType = 'array';
  
  public $etag;

  
  public function setAssignments($assignments)
  {
    $this->assignments = $assignments;
  }
  
  public function getAssignments()
  {
    return $this->assignments;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
}


class_alias(SasPortalPolicy::class, 'Google_Service_Sasportal_SasPortalPolicy');
