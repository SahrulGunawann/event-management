<?php


namespace Google\Service\ShoppingContent;

class ProductViewItemIssue extends \Google\Model
{
  
  public const RESOLUTION_UNKNOWN = 'UNKNOWN';
  
  public const RESOLUTION_MERCHANT_ACTION = 'MERCHANT_ACTION';
  
  public const RESOLUTION_PENDING_PROCESSING = 'PENDING_PROCESSING';
  protected $issueTypeType = ProductViewItemIssueItemIssueType::class;
  protected $issueTypeDataType = '';
  
  public $resolution;
  protected $severityType = ProductViewItemIssueItemIssueSeverity::class;
  protected $severityDataType = '';

  
  public function setIssueType(ProductViewItemIssueItemIssueType $issueType)
  {
    $this->issueType = $issueType;
  }
  
  public function getIssueType()
  {
    return $this->issueType;
  }
  
  public function setResolution($resolution)
  {
    $this->resolution = $resolution;
  }
  
  public function getResolution()
  {
    return $this->resolution;
  }
  
  public function setSeverity(ProductViewItemIssueItemIssueSeverity $severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
}


class_alias(ProductViewItemIssue::class, 'Google_Service_ShoppingContent_ProductViewItemIssue');
