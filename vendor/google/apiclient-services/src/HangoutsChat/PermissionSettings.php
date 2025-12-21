<?php


namespace Google\Service\HangoutsChat;

class PermissionSettings extends \Google\Model
{
  protected $manageAppsType = PermissionSetting::class;
  protected $manageAppsDataType = '';
  protected $manageMembersAndGroupsType = PermissionSetting::class;
  protected $manageMembersAndGroupsDataType = '';
  protected $manageWebhooksType = PermissionSetting::class;
  protected $manageWebhooksDataType = '';
  protected $modifySpaceDetailsType = PermissionSetting::class;
  protected $modifySpaceDetailsDataType = '';
  protected $postMessagesType = PermissionSetting::class;
  protected $postMessagesDataType = '';
  protected $replyMessagesType = PermissionSetting::class;
  protected $replyMessagesDataType = '';
  protected $toggleHistoryType = PermissionSetting::class;
  protected $toggleHistoryDataType = '';
  protected $useAtMentionAllType = PermissionSetting::class;
  protected $useAtMentionAllDataType = '';

  
  public function setManageApps(PermissionSetting $manageApps)
  {
    $this->manageApps = $manageApps;
  }
  
  public function getManageApps()
  {
    return $this->manageApps;
  }
  
  public function setManageMembersAndGroups(PermissionSetting $manageMembersAndGroups)
  {
    $this->manageMembersAndGroups = $manageMembersAndGroups;
  }
  
  public function getManageMembersAndGroups()
  {
    return $this->manageMembersAndGroups;
  }
  
  public function setManageWebhooks(PermissionSetting $manageWebhooks)
  {
    $this->manageWebhooks = $manageWebhooks;
  }
  
  public function getManageWebhooks()
  {
    return $this->manageWebhooks;
  }
  
  public function setModifySpaceDetails(PermissionSetting $modifySpaceDetails)
  {
    $this->modifySpaceDetails = $modifySpaceDetails;
  }
  
  public function getModifySpaceDetails()
  {
    return $this->modifySpaceDetails;
  }
  
  public function setPostMessages(PermissionSetting $postMessages)
  {
    $this->postMessages = $postMessages;
  }
  
  public function getPostMessages()
  {
    return $this->postMessages;
  }
  
  public function setReplyMessages(PermissionSetting $replyMessages)
  {
    $this->replyMessages = $replyMessages;
  }
  
  public function getReplyMessages()
  {
    return $this->replyMessages;
  }
  
  public function setToggleHistory(PermissionSetting $toggleHistory)
  {
    $this->toggleHistory = $toggleHistory;
  }
  
  public function getToggleHistory()
  {
    return $this->toggleHistory;
  }
  
  public function setUseAtMentionAll(PermissionSetting $useAtMentionAll)
  {
    $this->useAtMentionAll = $useAtMentionAll;
  }
  
  public function getUseAtMentionAll()
  {
    return $this->useAtMentionAll;
  }
}


class_alias(PermissionSettings::class, 'Google_Service_HangoutsChat_PermissionSettings');
