<?php


namespace Google\Service\Compute;

class MetadataFilter extends \Google\Collection
{
  
  public const FILTER_MATCH_CRITERIA_MATCH_ALL = 'MATCH_ALL';
  
  public const FILTER_MATCH_CRITERIA_MATCH_ANY = 'MATCH_ANY';
  
  public const FILTER_MATCH_CRITERIA_NOT_SET = 'NOT_SET';
  protected $collection_key = 'filterLabels';
  protected $filterLabelsType = MetadataFilterLabelMatch::class;
  protected $filterLabelsDataType = 'array';
  
  public $filterMatchCriteria;

  
  public function setFilterLabels($filterLabels)
  {
    $this->filterLabels = $filterLabels;
  }
  
  public function getFilterLabels()
  {
    return $this->filterLabels;
  }
  
  public function setFilterMatchCriteria($filterMatchCriteria)
  {
    $this->filterMatchCriteria = $filterMatchCriteria;
  }
  
  public function getFilterMatchCriteria()
  {
    return $this->filterMatchCriteria;
  }
}


class_alias(MetadataFilter::class, 'Google_Service_Compute_MetadataFilter');
