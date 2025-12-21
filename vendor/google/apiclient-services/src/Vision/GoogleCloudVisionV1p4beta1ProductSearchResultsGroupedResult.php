<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p4beta1ProductSearchResultsGroupedResult extends \Google\Collection
{
  protected $collection_key = 'results';
  protected $boundingPolyType = GoogleCloudVisionV1p4beta1BoundingPoly::class;
  protected $boundingPolyDataType = '';
  protected $objectAnnotationsType = GoogleCloudVisionV1p4beta1ProductSearchResultsObjectAnnotation::class;
  protected $objectAnnotationsDataType = 'array';
  protected $resultsType = GoogleCloudVisionV1p4beta1ProductSearchResultsResult::class;
  protected $resultsDataType = 'array';

  
  public function setBoundingPoly(GoogleCloudVisionV1p4beta1BoundingPoly $boundingPoly)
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


class_alias(GoogleCloudVisionV1p4beta1ProductSearchResultsGroupedResult::class, 'Google_Service_Vision_GoogleCloudVisionV1p4beta1ProductSearchResultsGroupedResult');
