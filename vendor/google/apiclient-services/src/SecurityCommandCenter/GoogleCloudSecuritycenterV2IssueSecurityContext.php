<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2IssueSecurityContext extends \Google\Model
{
  protected $aggregatedCountType = GoogleCloudSecuritycenterV2IssueSecurityContextAggregatedCount::class;
  protected $aggregatedCountDataType = '';
  protected $contextType = GoogleCloudSecuritycenterV2IssueSecurityContextContext::class;
  protected $contextDataType = '';

  
  public function setAggregatedCount(GoogleCloudSecuritycenterV2IssueSecurityContextAggregatedCount $aggregatedCount)
  {
    $this->aggregatedCount = $aggregatedCount;
  }
  
  public function getAggregatedCount()
  {
    return $this->aggregatedCount;
  }
  
  public function setContext(GoogleCloudSecuritycenterV2IssueSecurityContextContext $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
}


class_alias(GoogleCloudSecuritycenterV2IssueSecurityContext::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2IssueSecurityContext');
