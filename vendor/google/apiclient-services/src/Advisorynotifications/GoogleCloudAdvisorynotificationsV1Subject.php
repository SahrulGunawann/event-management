<?php


namespace Google\Service\Advisorynotifications;

class GoogleCloudAdvisorynotificationsV1Subject extends \Google\Model
{
  protected $textType = GoogleCloudAdvisorynotificationsV1Text::class;
  protected $textDataType = '';

  
  public function setText(GoogleCloudAdvisorynotificationsV1Text $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudAdvisorynotificationsV1Subject::class, 'Google_Service_Advisorynotifications_GoogleCloudAdvisorynotificationsV1Subject');
