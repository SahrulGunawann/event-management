<?php


namespace Google\Service\Compute;

class RouteAsPath extends \Google\Collection
{
  public const PATH_SEGMENT_TYPE_AS_CONFED_SEQUENCE = 'AS_CONFED_SEQUENCE';
  public const PATH_SEGMENT_TYPE_AS_CONFED_SET = 'AS_CONFED_SET';
  public const PATH_SEGMENT_TYPE_AS_SEQUENCE = 'AS_SEQUENCE';
  public const PATH_SEGMENT_TYPE_AS_SET = 'AS_SET';
  protected $collection_key = 'asLists';
  
  public $asLists;
  
  public $pathSegmentType;

  
  public function setAsLists($asLists)
  {
    $this->asLists = $asLists;
  }
  
  public function getAsLists()
  {
    return $this->asLists;
  }
  
  public function setPathSegmentType($pathSegmentType)
  {
    $this->pathSegmentType = $pathSegmentType;
  }
  
  public function getPathSegmentType()
  {
    return $this->pathSegmentType;
  }
}


class_alias(RouteAsPath::class, 'Google_Service_Compute_RouteAsPath');
