<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1ReleaseNotes extends \Google\Model
{
  
  public $text;

  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleFirebaseAppdistroV1ReleaseNotes::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1ReleaseNotes');
