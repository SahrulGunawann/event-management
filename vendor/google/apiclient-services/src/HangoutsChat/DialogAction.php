<?php


namespace Google\Service\HangoutsChat;

class DialogAction extends \Google\Model
{
  protected $actionStatusType = ActionStatus::class;
  protected $actionStatusDataType = '';
  protected $dialogType = Dialog::class;
  protected $dialogDataType = '';

  
  public function setActionStatus(ActionStatus $actionStatus)
  {
    $this->actionStatus = $actionStatus;
  }
  
  public function getActionStatus()
  {
    return $this->actionStatus;
  }
  
  public function setDialog(Dialog $dialog)
  {
    $this->dialog = $dialog;
  }
  
  public function getDialog()
  {
    return $this->dialog;
  }
}


class_alias(DialogAction::class, 'Google_Service_HangoutsChat_DialogAction');
