<?php


namespace Google\Service\Vision;

class GroupedResult extends \Google\Collection
{
  protected $collection_key = 'results';
  protected $boundingPolyType = BoundingPoly::class;
  protected $boundingPolyDataType = '';
  protected $objectAnnotationsType = ObjectAnnotation::class;
  protected $objectAnnotationsDataType = 'array';
  protected $resultsType = Result::class;
  protected $resultsDataType = 'array';

  
  public function setBoundingPoly(BoundingPoly $boundingPoly)
  {
    $this->boundingPoly = $boundingPoly;
  }
  
  public function getBoundingPoly()
  {
    return $this->boundingPoly;
  }
  
  public function setObjectAnnotations($objectAnnotations)
  {
    $this->objectAnnotations = $objectAnnotations;
  }
  
  public function getObjectAnnotations()
  {
    return $this->objectAnnotations;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
}


class_alias(GroupedResult::class, 'Google_Service_Vision_GroupedResult');
