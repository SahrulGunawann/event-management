<?php


namespace Google\Service\ShoppingContent;

class RenderProductIssuesResponse extends \Google\Collection
{
  protected $collection_key = 'issues';
  protected $alternateDisputeResolutionType = AlternateDisputeResolution::class;
  protected $alternateDisputeResolutionDataType = '';
  protected $issuesType = ProductIssue::class;
  protected $issuesDataType = 'array';

  
  public function setAlternateDisputeResolution(AlternateDisputeResolution $alternateDisputeResolution)
  {
    $this->alternateDisputeResolution = $alternateDisputeResolution;
  }
  
  public function getAlternateDisputeResolution()
  {
    return $this->alternateDisputeResolution;
  }
  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
  }
}


class_alias(RenderProductIssuesResponse::class, 'Google_Service_ShoppingContent_RenderProductIssuesResponse');
