<?php


namespace Google\Service\CloudSearch;

class HostAppActionMarkup extends \Google\Model
{
  protected $calendarActionType = CalendarClientActionMarkup::class;
  protected $calendarActionDataType = '';
  protected $chatActionType = ChatClientActionMarkup::class;
  protected $chatActionDataType = '';
  protected $driveActionType = DriveClientActionMarkup::class;
  protected $driveActionDataType = '';
  protected $editorActionType = EditorClientActionMarkup::class;
  protected $editorActionDataType = '';
  protected $gmailActionType = GmailClientActionMarkup::class;
  protected $gmailActionDataType = '';
  protected $sheetsActionType = SheetsClientActionMarkup::class;
  protected $sheetsActionDataType = '';

  
  public function setCalendarAction(CalendarClientActionMarkup $calendarAction)
  {
    $this->calendarAction = $calendarAction;
  }
  
  public function getCalendarAction()
  {
    return $this->calendarAction;
  }
  
  public function setChatAction(ChatClientActionMarkup $chatAction)
  {
    $this->chatAction = $chatAction;
  }
  
  public function getChatAction()
  {
    return $this->chatAction;
  }
  
  public function setDriveAction(DriveClientActionMarkup $driveAction)
  {
    $this->driveAction = $driveAction;
  }
  
  public function getDriveAction()
  {
    return $this->driveAction;
  }
  
  public function setEditorAction(EditorClientActionMarkup $editorAction)
  {
    $this->editorAction = $editorAction;
  }
  
  public function getEditorAction()
  {
    return $this->editorAction;
  }
  
  public function setGmailAction(GmailClientActionMarkup $gmailAction)
  {
    $this->gmailAction = $gmailAction;
  }
  
  public function getGmailAction()
  {
    return $this->gmailAction;
  }
  
  public function setSheetsAction(SheetsClientActionMarkup $sheetsAction)
  {
    $this->sheetsAction = $sheetsAction;
  }
  
  public function getSheetsAction()
  {
    return $this->sheetsAction;
  }
}


class_alias(HostAppActionMarkup::class, 'Google_Service_CloudSearch_HostAppActionMarkup');
