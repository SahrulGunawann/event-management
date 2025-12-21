<?php


namespace Google\Service\Merchant;

class ItemIssue extends \Google\Model
{
  
  public $resolution;
  protected $severityType = ItemIssueSeverity::class;
  protected $severityDataType = '';
  protected $typeType = ItemIssueType::class;
  protected $typeDataType = '';

  
  public function setResolution($resolution)
  {
    $this->resolution = $resolution;
  }
  
  public function getResolution()
  {
    return $this->resolution;
  }
  
  public function setSeverity(ItemIssueSeverity $severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setType(ItemIssueType $type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ItemIssue::class, 'Google_Service_Merchant_ItemIssue');
