<?php


namespace Google\Service\Vault;

class CountArtifactsResponse extends \Google\Model
{
  protected $groupsCountResultType = GroupsCountResult::class;
  protected $groupsCountResultDataType = '';
  protected $mailCountResultType = MailCountResult::class;
  protected $mailCountResultDataType = '';
  
  public $totalCount;

  
  public function setGroupsCountResult(GroupsCountResult $groupsCountResult)
  {
    $this->groupsCountResult = $groupsCountResult;
  }
  
  public function getGroupsCountResult()
  {
    return $this->groupsCountResult;
  }
  
  public function setMailCountResult(MailCountResult $mailCountResult)
  {
    $this->mailCountResult = $mailCountResult;
  }
  
  public function getMailCountResult()
  {
    return $this->mailCountResult;
  }
  
  public function setTotalCount($totalCount)
  {
    $this->totalCount = $totalCount;
  }
  
  public function getTotalCount()
  {
    return $this->totalCount;
  }
}


class_alias(CountArtifactsResponse::class, 'Google_Service_Vault_CountArtifactsResponse');
