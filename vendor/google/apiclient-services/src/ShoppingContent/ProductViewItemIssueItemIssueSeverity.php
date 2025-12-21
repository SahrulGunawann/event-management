<?php


namespace Google\Service\ShoppingContent;

class ProductViewItemIssueItemIssueSeverity extends \Google\Collection
{
  
  public const AGGREGATED_SEVERITY_AGGREGATED_ISSUE_SEVERITY_UNSPECIFIED = 'AGGREGATED_ISSUE_SEVERITY_UNSPECIFIED';
  
  public const AGGREGATED_SEVERITY_DISAPPROVED = 'DISAPPROVED';
  
  public const AGGREGATED_SEVERITY_DEMOTED = 'DEMOTED';
  
  public const AGGREGATED_SEVERITY_PENDING = 'PENDING';
  protected $collection_key = 'severityPerDestination';
  
  public $aggregatedSeverity;
  protected $severityPerDestinationType = ProductViewItemIssueIssueSeverityPerDestination::class;
  protected $severityPerDestinationDataType = 'array';

  
  public function setAggregatedSeverity($aggregatedSeverity)
  {
    $this->aggregatedSeverity = $aggregatedSeverity;
  }
  
  public function getAggregatedSeverity()
  {
    return $this->aggregatedSeverity;
  }
  
  public function setSeverityPerDestination($severityPerDestination)
  {
    $this->severityPerDestination = $severityPerDestination;
  }
  
  public function getSeverityPerDestination()
  {
    return $this->severityPerDestination;
  }
}


class_alias(ProductViewItemIssueItemIssueSeverity::class, 'Google_Service_ShoppingContent_ProductViewItemIssueItemIssueSeverity');
