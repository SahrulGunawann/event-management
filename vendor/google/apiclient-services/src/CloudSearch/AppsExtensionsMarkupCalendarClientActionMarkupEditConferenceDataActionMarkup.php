<?php


namespace Google\Service\CloudSearch;

class AppsExtensionsMarkupCalendarClientActionMarkupEditConferenceDataActionMarkup extends \Google\Model
{
  protected $conferenceDataType = AppsExtensionsMarkupCalendarClientActionMarkupConferenceDataMarkup::class;
  protected $conferenceDataDataType = '';

  
  public function setConferenceData(AppsExtensionsMarkupCalendarClientActionMarkupConferenceDataMarkup $conferenceData)
  {
    $this->conferenceData = $conferenceData;
  }
  
  public function getConferenceData()
  {
    return $this->conferenceData;
  }
}


class_alias(AppsExtensionsMarkupCalendarClientActionMarkupEditConferenceDataActionMarkup::class, 'Google_Service_CloudSearch_AppsExtensionsMarkupCalendarClientActionMarkupEditConferenceDataActionMarkup');
