<?php


namespace Google\Service\ShoppingContent;

class RenderAccountIssuesResponse extends \Google\Collection
{
  protected $collection_key = 'issues';
  protected $alternateDisputeResolutionType = AlternateDisputeResolution::class;
  protected $alternateDisputeResolutionDataType = '';
  protected $issuesType = AccountIssue::class;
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


class_alias(RenderAccountIssuesResponse::class, 'Google_Service_ShoppingContent_RenderAccountIssuesResponse');
