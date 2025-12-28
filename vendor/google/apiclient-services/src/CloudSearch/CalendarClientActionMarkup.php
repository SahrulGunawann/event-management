<?php


namespace Google\Service\CloudSearch;

class CalendarClientActionMarkup extends \Google\Model
{
  protected $addAttachmentsActionMarkupType = AppsExtensionsMarkupCalendarClientActionMarkupAddAttachmentsActionMarkup::class;
  protected $addAttachmentsActionMarkupDataType = '';
  protected $editAttendeesActionMarkupType = AppsExtensionsMarkupCalendarClientActionMarkupEditAttendeesActionMarkup::class;
  protected $editAttendeesActionMarkupDataType = '';
  protected $editConferenceDataActionMarkupType = AppsExtensionsMarkupCalendarClientActionMarkupEditConferenceDataActionMarkup::class;
  protected $editConferenceDataActionMarkupDataType = '';

  
  public function setAddAttachmentsActionMarkup(AppsExtensionsMarkupCalendarClientActionMarkupAddAttachmentsActionMarkup $addAttachmentsActionMarkup)
  {
    $this->addAttachmentsActionMarkup = $addAttachmentsActionMarkup;
  }
  
  public function getAddAttachmentsActionMarkup()
  {
    return $this->addAttachmentsActionMarkup;
  }
  
  public function setEditAttendeesActionMarkup(AppsExtensionsMarkupCalendarClientActionMarkupEditAttendeesActionMarkup $editAttendeesActionMarkup)
  {
    $this->editAttendeesActionMarkup = $editAttendeesActionMarkup;
  }
  
  public function getEditAttendeesActionMarkup()
  {
    return $this->editAttendeesActionMarkup;
  }
  
  public function setEditConferenceDataActionMarkup(AppsExtensionsMarkupCalendarClientActionMarkupEditConferenceDataActionMarkup $editConferenceDataActionMarkup)
  {
    $this->editConferenceDataActionMarkup = $editConferenceDataActionMarkup;
  }
  
  public function getEditConferenceDataActionMarkup()
  {
    return $this->editConferenceDataActionMarkup;
  }
}


class_alias(CalendarClientActionMarkup::class, 'Google_Service_CloudSearch_CalendarClientActionMarkup');
