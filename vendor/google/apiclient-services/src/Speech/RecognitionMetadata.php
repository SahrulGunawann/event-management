<?php


namespace Google\Service\Speech;

class RecognitionMetadata extends \Google\Model
{
  
  public const INTERACTION_TYPE_INTERACTION_TYPE_UNSPECIFIED = 'INTERACTION_TYPE_UNSPECIFIED';
  
  public const INTERACTION_TYPE_DISCUSSION = 'DISCUSSION';
  
  public const INTERACTION_TYPE_PRESENTATION = 'PRESENTATION';
  
  public const INTERACTION_TYPE_PHONE_CALL = 'PHONE_CALL';
  
  public const INTERACTION_TYPE_VOICEMAIL = 'VOICEMAIL';
  
  public const INTERACTION_TYPE_PROFESSIONALLY_PRODUCED = 'PROFESSIONALLY_PRODUCED';
  
  public const INTERACTION_TYPE_VOICE_SEARCH = 'VOICE_SEARCH';
  
  public const INTERACTION_TYPE_VOICE_COMMAND = 'VOICE_COMMAND';
  
  public const INTERACTION_TYPE_DICTATION = 'DICTATION';
  
  public const MICROPHONE_DISTANCE_MICROPHONE_DISTANCE_UNSPECIFIED = 'MICROPHONE_DISTANCE_UNSPECIFIED';
  
  public const MICROPHONE_DISTANCE_NEARFIELD = 'NEARFIELD';
  
  public const MICROPHONE_DISTANCE_MIDFIELD = 'MIDFIELD';
  
  public const MICROPHONE_DISTANCE_FARFIELD = 'FARFIELD';
  
  public const ORIGINAL_MEDIA_TYPE_ORIGINAL_MEDIA_TYPE_UNSPECIFIED = 'ORIGINAL_MEDIA_TYPE_UNSPECIFIED';
  
  public const ORIGINAL_MEDIA_TYPE_AUDIO = 'AUDIO';
  
  public const ORIGINAL_MEDIA_TYPE_VIDEO = 'VIDEO';
  
  public const RECORDING_DEVICE_TYPE_RECORDING_DEVICE_TYPE_UNSPECIFIED = 'RECORDING_DEVICE_TYPE_UNSPECIFIED';
  
  public const RECORDING_DEVICE_TYPE_SMARTPHONE = 'SMARTPHONE';
  
  public const RECORDING_DEVICE_TYPE_PC = 'PC';
  
  public const RECORDING_DEVICE_TYPE_PHONE_LINE = 'PHONE_LINE';
  
  public const RECORDING_DEVICE_TYPE_VEHICLE = 'VEHICLE';
  
  public const RECORDING_DEVICE_TYPE_OTHER_OUTDOOR_DEVICE = 'OTHER_OUTDOOR_DEVICE';
  
  public const RECORDING_DEVICE_TYPE_OTHER_INDOOR_DEVICE = 'OTHER_INDOOR_DEVICE';
  
  public $audioTopic;
  
  public $industryNaicsCodeOfAudio;
  
  public $interactionType;
  
  public $microphoneDistance;
  
  public $originalMediaType;
  
  public $originalMimeType;
  
  public $recordingDeviceName;
  
  public $recordingDeviceType;

  
  public function setAudioTopic($audioTopic)
  {
    $this->audioTopic = $audioTopic;
  }
  
  public function getAudioTopic()
  {
    return $this->audioTopic;
  }
  
  public function setIndustryNaicsCodeOfAudio($industryNaicsCodeOfAudio)
  {
    $this->industryNaicsCodeOfAudio = $industryNaicsCodeOfAudio;
  }
  
  public function getIndustryNaicsCodeOfAudio()
  {
    return $this->industryNaicsCodeOfAudio;
  }
  
  public function setInteractionType($interactionType)
  {
    $this->interactionType = $interactionType;
  }
  
  public function getInteractionType()
  {
    return $this->interactionType;
  }
  
  public function setMicrophoneDistance($microphoneDistance)
  {
    $this->microphoneDistance = $microphoneDistance;
  }
  
  public function getMicrophoneDistance()
  {
    return $this->microphoneDistance;
  }
  
  public function setOriginalMediaType($originalMediaType)
  {
    $this->originalMediaType = $originalMediaType;
  }
  
  public function getOriginalMediaType()
  {
    return $this->originalMediaType;
  }
  
  public function setOriginalMimeType($originalMimeType)
  {
    $this->originalMimeType = $originalMimeType;
  }
  
  public function getOriginalMimeType()
  {
    return $this->originalMimeType;
  }
  
  public function setRecordingDeviceName($recordingDeviceName)
  {
    $this->recordingDeviceName = $recordingDeviceName;
  }
  
  public function getRecordingDeviceName()
  {
    return $this->recordingDeviceName;
  }
  
  public function setRecordingDeviceType($recordingDeviceType)
  {
    $this->recordingDeviceType = $recordingDeviceType;
  }
  
  public function getRecordingDeviceType()
  {
    return $this->recordingDeviceType;
  }
}


class_alias(RecognitionMetadata::class, 'Google_Service_Speech_RecognitionMetadata');
