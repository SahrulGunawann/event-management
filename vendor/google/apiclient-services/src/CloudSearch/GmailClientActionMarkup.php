<?php


namespace Google\Service\CloudSearch;

class GmailClientActionMarkup extends \Google\Model
{
  protected $addonComposeUiActionMarkupType = AddonComposeUiActionMarkup::class;
  protected $addonComposeUiActionMarkupDataType = '';
  protected $openCreatedDraftActionMarkupType = OpenCreatedDraftActionMarkup::class;
  protected $openCreatedDraftActionMarkupDataType = '';
  protected $taskActionType = TaskActionMarkup::class;
  protected $taskActionDataType = '';
  protected $updateDraftActionMarkupType = UpdateDraftActionMarkup::class;
  protected $updateDraftActionMarkupDataType = '';

  
  public function setAddonComposeUiActionMarkup(AddonComposeUiActionMarkup $addonComposeUiActionMarkup)
  {
    $this->addonComposeUiActionMarkup = $addonComposeUiActionMarkup;
  }
  
  public function getAddonComposeUiActionMarkup()
  {
    return $this->addonComposeUiActionMarkup;
  }
  
  public function setOpenCreatedDraftActionMarkup(OpenCreatedDraftActionMarkup $openCreatedDraftActionMarkup)
  {
    $this->openCreatedDraftActionMarkup = $openCreatedDraftActionMarkup;
  }
  
  public function getOpenCreatedDraftActionMarkup()
  {
    return $this->openCreatedDraftActionMarkup;
  }
  
  public function setTaskAction(TaskActionMarkup $taskAction)
  {
    $this->taskAction = $taskAction;
  }
  
  public function getTaskAction()
  {
    return $this->taskAction;
  }
  
  public function setUpdateDraftActionMarkup(UpdateDraftActionMarkup $updateDraftActionMarkup)
  {
    $this->updateDraftActionMarkup = $updateDraftActionMarkup;
  }
  
  public function getUpdateDraftActionMarkup()
  {
    return $this->updateDraftActionMarkup;
  }
}


class_alias(GmailClientActionMarkup::class, 'Google_Service_CloudSearch_GmailClientActionMarkup');
