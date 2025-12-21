<?php


namespace Google\Service\Books;

class Usersettings extends \Google\Model
{
  
  public $kind;
  protected $notesExportType = UsersettingsNotesExport::class;
  protected $notesExportDataType = '';
  protected $notificationType = UsersettingsNotification::class;
  protected $notificationDataType = '';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNotesExport(UsersettingsNotesExport $notesExport)
  {
    $this->notesExport = $notesExport;
  }
  
  public function getNotesExport()
  {
    return $this->notesExport;
  }
  
  public function setNotification(UsersettingsNotification $notification)
  {
    $this->notification = $notification;
  }
  
  public function getNotification()
  {
    return $this->notification;
  }
}


class_alias(Usersettings::class, 'Google_Service_Books_Usersettings');
