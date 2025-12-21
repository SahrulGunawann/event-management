<?php


namespace Google\Service\AndroidManagement;

class UsageLogEvent extends \Google\Model
{
  
  public const EVENT_TYPE_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_ADB_SHELL_COMMAND = 'ADB_SHELL_COMMAND';
  
  public const EVENT_TYPE_ADB_SHELL_INTERACTIVE = 'ADB_SHELL_INTERACTIVE';
  
  public const EVENT_TYPE_APP_PROCESS_START = 'APP_PROCESS_START';
  
  public const EVENT_TYPE_KEYGUARD_DISMISSED = 'KEYGUARD_DISMISSED';
  
  public const EVENT_TYPE_KEYGUARD_DISMISS_AUTH_ATTEMPT = 'KEYGUARD_DISMISS_AUTH_ATTEMPT';
  
  public const EVENT_TYPE_KEYGUARD_SECURED = 'KEYGUARD_SECURED';
  
  public const EVENT_TYPE_FILE_PULLED = 'FILE_PULLED';
  
  public const EVENT_TYPE_FILE_PUSHED = 'FILE_PUSHED';
  
  public const EVENT_TYPE_CERT_AUTHORITY_INSTALLED = 'CERT_AUTHORITY_INSTALLED';
  
  public const EVENT_TYPE_CERT_AUTHORITY_REMOVED = 'CERT_AUTHORITY_REMOVED';
  
  public const EVENT_TYPE_CERT_VALIDATION_FAILURE = 'CERT_VALIDATION_FAILURE';
  
  public const EVENT_TYPE_CRYPTO_SELF_TEST_COMPLETED = 'CRYPTO_SELF_TEST_COMPLETED';
  
  public const EVENT_TYPE_KEY_DESTRUCTION = 'KEY_DESTRUCTION';
  
  public const EVENT_TYPE_KEY_GENERATED = 'KEY_GENERATED';
  
  public const EVENT_TYPE_KEY_IMPORT = 'KEY_IMPORT';
  
  public const EVENT_TYPE_KEY_INTEGRITY_VIOLATION = 'KEY_INTEGRITY_VIOLATION';
  
  public const EVENT_TYPE_LOGGING_STARTED = 'LOGGING_STARTED';
  
  public const EVENT_TYPE_LOGGING_STOPPED = 'LOGGING_STOPPED';
  
  public const EVENT_TYPE_LOG_BUFFER_SIZE_CRITICAL = 'LOG_BUFFER_SIZE_CRITICAL';
  
  public const EVENT_TYPE_MEDIA_MOUNT = 'MEDIA_MOUNT';
  
  public const EVENT_TYPE_MEDIA_UNMOUNT = 'MEDIA_UNMOUNT';
  
  public const EVENT_TYPE_OS_SHUTDOWN = 'OS_SHUTDOWN';
  
  public const EVENT_TYPE_OS_STARTUP = 'OS_STARTUP';
  
  public const EVENT_TYPE_REMOTE_LOCK = 'REMOTE_LOCK';
  
  public const EVENT_TYPE_WIPE_FAILURE = 'WIPE_FAILURE';
  
  public const EVENT_TYPE_CONNECT = 'CONNECT';
  
  public const EVENT_TYPE_DNS = 'DNS';
  
  public const EVENT_TYPE_STOP_LOST_MODE_USER_ATTEMPT = 'STOP_LOST_MODE_USER_ATTEMPT';
  
  public const EVENT_TYPE_LOST_MODE_OUTGOING_PHONE_CALL = 'LOST_MODE_OUTGOING_PHONE_CALL';
  
  public const EVENT_TYPE_LOST_MODE_LOCATION = 'LOST_MODE_LOCATION';
  
  public const EVENT_TYPE_ENROLLMENT_COMPLETE = 'ENROLLMENT_COMPLETE';
  
  public const EVENT_TYPE_BACKUP_SERVICE_TOGGLED = 'BACKUP_SERVICE_TOGGLED';
  protected $adbShellCommandEventType = AdbShellCommandEvent::class;
  protected $adbShellCommandEventDataType = '';
  protected $adbShellInteractiveEventType = AdbShellInteractiveEvent::class;
  protected $adbShellInteractiveEventDataType = '';
  protected $appProcessStartEventType = AppProcessStartEvent::class;
  protected $appProcessStartEventDataType = '';
  protected $backupServiceToggledEventType = BackupServiceToggledEvent::class;
  protected $backupServiceToggledEventDataType = '';
  protected $certAuthorityInstalledEventType = CertAuthorityInstalledEvent::class;
  protected $certAuthorityInstalledEventDataType = '';
  protected $certAuthorityRemovedEventType = CertAuthorityRemovedEvent::class;
  protected $certAuthorityRemovedEventDataType = '';
  protected $certValidationFailureEventType = CertValidationFailureEvent::class;
  protected $certValidationFailureEventDataType = '';
  protected $connectEventType = ConnectEvent::class;
  protected $connectEventDataType = '';
  protected $cryptoSelfTestCompletedEventType = CryptoSelfTestCompletedEvent::class;
  protected $cryptoSelfTestCompletedEventDataType = '';
  protected $dnsEventType = DnsEvent::class;
  protected $dnsEventDataType = '';
  protected $enrollmentCompleteEventType = EnrollmentCompleteEvent::class;
  protected $enrollmentCompleteEventDataType = '';
  
  public $eventId;
  
  public $eventTime;
  
  public $eventType;
  protected $filePulledEventType = FilePulledEvent::class;
  protected $filePulledEventDataType = '';
  protected $filePushedEventType = FilePushedEvent::class;
  protected $filePushedEventDataType = '';
  protected $keyDestructionEventType = KeyDestructionEvent::class;
  protected $keyDestructionEventDataType = '';
  protected $keyGeneratedEventType = KeyGeneratedEvent::class;
  protected $keyGeneratedEventDataType = '';
  protected $keyImportEventType = KeyImportEvent::class;
  protected $keyImportEventDataType = '';
  protected $keyIntegrityViolationEventType = KeyIntegrityViolationEvent::class;
  protected $keyIntegrityViolationEventDataType = '';
  protected $keyguardDismissAuthAttemptEventType = KeyguardDismissAuthAttemptEvent::class;
  protected $keyguardDismissAuthAttemptEventDataType = '';
  protected $keyguardDismissedEventType = KeyguardDismissedEvent::class;
  protected $keyguardDismissedEventDataType = '';
  protected $keyguardSecuredEventType = KeyguardSecuredEvent::class;
  protected $keyguardSecuredEventDataType = '';
  protected $logBufferSizeCriticalEventType = LogBufferSizeCriticalEvent::class;
  protected $logBufferSizeCriticalEventDataType = '';
  protected $loggingStartedEventType = LoggingStartedEvent::class;
  protected $loggingStartedEventDataType = '';
  protected $loggingStoppedEventType = LoggingStoppedEvent::class;
  protected $loggingStoppedEventDataType = '';
  protected $lostModeLocationEventType = LostModeLocationEvent::class;
  protected $lostModeLocationEventDataType = '';
  protected $lostModeOutgoingPhoneCallEventType = LostModeOutgoingPhoneCallEvent::class;
  protected $lostModeOutgoingPhoneCallEventDataType = '';
  protected $mediaMountEventType = MediaMountEvent::class;
  protected $mediaMountEventDataType = '';
  protected $mediaUnmountEventType = MediaUnmountEvent::class;
  protected $mediaUnmountEventDataType = '';
  protected $osShutdownEventType = OsShutdownEvent::class;
  protected $osShutdownEventDataType = '';
  protected $osStartupEventType = OsStartupEvent::class;
  protected $osStartupEventDataType = '';
  protected $remoteLockEventType = RemoteLockEvent::class;
  protected $remoteLockEventDataType = '';
  protected $stopLostModeUserAttemptEventType = StopLostModeUserAttemptEvent::class;
  protected $stopLostModeUserAttemptEventDataType = '';
  protected $wipeFailureEventType = WipeFailureEvent::class;
  protected $wipeFailureEventDataType = '';

  
  public function setAdbShellCommandEvent(AdbShellCommandEvent $adbShellCommandEvent)
  {
    $this->adbShellCommandEvent = $adbShellCommandEvent;
  }
  
  public function getAdbShellCommandEvent()
  {
    return $this->adbShellCommandEvent;
  }
  
  public function setAdbShellInteractiveEvent(AdbShellInteractiveEvent $adbShellInteractiveEvent)
  {
    $this->adbShellInteractiveEvent = $adbShellInteractiveEvent;
  }
  
  public function getAdbShellInteractiveEvent()
  {
    return $this->adbShellInteractiveEvent;
  }
  
  public function setAppProcessStartEvent(AppProcessStartEvent $appProcessStartEvent)
  {
    $this->appProcessStartEvent = $appProcessStartEvent;
  }
  
  public function getAppProcessStartEvent()
  {
    return $this->appProcessStartEvent;
  }
  
  public function setBackupServiceToggledEvent(BackupServiceToggledEvent $backupServiceToggledEvent)
  {
    $this->backupServiceToggledEvent = $backupServiceToggledEvent;
  }
  
  public function getBackupServiceToggledEvent()
  {
    return $this->backupServiceToggledEvent;
  }
  
  public function setCertAuthorityInstalledEvent(CertAuthorityInstalledEvent $certAuthorityInstalledEvent)
  {
    $this->certAuthorityInstalledEvent = $certAuthorityInstalledEvent;
  }
  
  public function getCertAuthorityInstalledEvent()
  {
    return $this->certAuthorityInstalledEvent;
  }
  
  public function setCertAuthorityRemovedEvent(CertAuthorityRemovedEvent $certAuthorityRemovedEvent)
  {
    $this->certAuthorityRemovedEvent = $certAuthorityRemovedEvent;
  }
  
  public function getCertAuthorityRemovedEvent()
  {
    return $this->certAuthorityRemovedEvent;
  }
  
  public function setCertValidationFailureEvent(CertValidationFailureEvent $certValidationFailureEvent)
  {
    $this->certValidationFailureEvent = $certValidationFailureEvent;
  }
  
  public function getCertValidationFailureEvent()
  {
    return $this->certValidationFailureEvent;
  }
  
  public function setConnectEvent(ConnectEvent $connectEvent)
  {
    $this->connectEvent = $connectEvent;
  }
  
  public function getConnectEvent()
  {
    return $this->connectEvent;
  }
  
  public function setCryptoSelfTestCompletedEvent(CryptoSelfTestCompletedEvent $cryptoSelfTestCompletedEvent)
  {
    $this->cryptoSelfTestCompletedEvent = $cryptoSelfTestCompletedEvent;
  }
  
  public function getCryptoSelfTestCompletedEvent()
  {
    return $this->cryptoSelfTestCompletedEvent;
  }
  
  public function setDnsEvent(DnsEvent $dnsEvent)
  {
    $this->dnsEvent = $dnsEvent;
  }
  
  public function getDnsEvent()
  {
    return $this->dnsEvent;
  }
  
  public function setEnrollmentCompleteEvent(EnrollmentCompleteEvent $enrollmentCompleteEvent)
  {
    $this->enrollmentCompleteEvent = $enrollmentCompleteEvent;
  }
  
  public function getEnrollmentCompleteEvent()
  {
    return $this->enrollmentCompleteEvent;
  }
  
  public function setEventId($eventId)
  {
    $this->eventId = $eventId;
  }
  
  public function getEventId()
  {
    return $this->eventId;
  }
  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setFilePulledEvent(FilePulledEvent $filePulledEvent)
  {
    $this->filePulledEvent = $filePulledEvent;
  }
  
  public function getFilePulledEvent()
  {
    return $this->filePulledEvent;
  }
  
  public function setFilePushedEvent(FilePushedEvent $filePushedEvent)
  {
    $this->filePushedEvent = $filePushedEvent;
  }
  
  public function getFilePushedEvent()
  {
    return $this->filePushedEvent;
  }
  
  public function setKeyDestructionEvent(KeyDestructionEvent $keyDestructionEvent)
  {
    $this->keyDestructionEvent = $keyDestructionEvent;
  }
  
  public function getKeyDestructionEvent()
  {
    return $this->keyDestructionEvent;
  }
  
  public function setKeyGeneratedEvent(KeyGeneratedEvent $keyGeneratedEvent)
  {
    $this->keyGeneratedEvent = $keyGeneratedEvent;
  }
  
  public function getKeyGeneratedEvent()
  {
    return $this->keyGeneratedEvent;
  }
  
  public function setKeyImportEvent(KeyImportEvent $keyImportEvent)
  {
    $this->keyImportEvent = $keyImportEvent;
  }
  
  public function getKeyImportEvent()
  {
    return $this->keyImportEvent;
  }
  
  public function setKeyIntegrityViolationEvent(KeyIntegrityViolationEvent $keyIntegrityViolationEvent)
  {
    $this->keyIntegrityViolationEvent = $keyIntegrityViolationEvent;
  }
  
  public function getKeyIntegrityViolationEvent()
  {
    return $this->keyIntegrityViolationEvent;
  }
  
  public function setKeyguardDismissAuthAttemptEvent(KeyguardDismissAuthAttemptEvent $keyguardDismissAuthAttemptEvent)
  {
    $this->keyguardDismissAuthAttemptEvent = $keyguardDismissAuthAttemptEvent;
  }
  
  public function getKeyguardDismissAuthAttemptEvent()
  {
    return $this->keyguardDismissAuthAttemptEvent;
  }
  
  public function setKeyguardDismissedEvent(KeyguardDismissedEvent $keyguardDismissedEvent)
  {
    $this->keyguardDismissedEvent = $keyguardDismissedEvent;
  }
  
  public function getKeyguardDismissedEvent()
  {
    return $this->keyguardDismissedEvent;
  }
  
  public function setKeyguardSecuredEvent(KeyguardSecuredEvent $keyguardSecuredEvent)
  {
    $this->keyguardSecuredEvent = $keyguardSecuredEvent;
  }
  
  public function getKeyguardSecuredEvent()
  {
    return $this->keyguardSecuredEvent;
  }
  
  public function setLogBufferSizeCriticalEvent(LogBufferSizeCriticalEvent $logBufferSizeCriticalEvent)
  {
    $this->logBufferSizeCriticalEvent = $logBufferSizeCriticalEvent;
  }
  
  public function getLogBufferSizeCriticalEvent()
  {
    return $this->logBufferSizeCriticalEvent;
  }
  
  public function setLoggingStartedEvent(LoggingStartedEvent $loggingStartedEvent)
  {
    $this->loggingStartedEvent = $loggingStartedEvent;
  }
  
  public function getLoggingStartedEvent()
  {
    return $this->loggingStartedEvent;
  }
  
  public function setLoggingStoppedEvent(LoggingStoppedEvent $loggingStoppedEvent)
  {
    $this->loggingStoppedEvent = $loggingStoppedEvent;
  }
  
  public function getLoggingStoppedEvent()
  {
    return $this->loggingStoppedEvent;
  }
  
  public function setLostModeLocationEvent(LostModeLocationEvent $lostModeLocationEvent)
  {
    $this->lostModeLocationEvent = $lostModeLocationEvent;
  }
  
  public function getLostModeLocationEvent()
  {
    return $this->lostModeLocationEvent;
  }
  
  public function setLostModeOutgoingPhoneCallEvent(LostModeOutgoingPhoneCallEvent $lostModeOutgoingPhoneCallEvent)
  {
    $this->lostModeOutgoingPhoneCallEvent = $lostModeOutgoingPhoneCallEvent;
  }
  
  public function getLostModeOutgoingPhoneCallEvent()
  {
    return $this->lostModeOutgoingPhoneCallEvent;
  }
  
  public function setMediaMountEvent(MediaMountEvent $mediaMountEvent)
  {
    $this->mediaMountEvent = $mediaMountEvent;
  }
  
  public function getMediaMountEvent()
  {
    return $this->mediaMountEvent;
  }
  
  public function setMediaUnmountEvent(MediaUnmountEvent $mediaUnmountEvent)
  {
    $this->mediaUnmountEvent = $mediaUnmountEvent;
  }
  
  public function getMediaUnmountEvent()
  {
    return $this->mediaUnmountEvent;
  }
  
  public function setOsShutdownEvent(OsShutdownEvent $osShutdownEvent)
  {
    $this->osShutdownEvent = $osShutdownEvent;
  }
  
  public function getOsShutdownEvent()
  {
    return $this->osShutdownEvent;
  }
  
  public function setOsStartupEvent(OsStartupEvent $osStartupEvent)
  {
    $this->osStartupEvent = $osStartupEvent;
  }
  
  public function getOsStartupEvent()
  {
    return $this->osStartupEvent;
  }
  
  public function setRemoteLockEvent(RemoteLockEvent $remoteLockEvent)
  {
    $this->remoteLockEvent = $remoteLockEvent;
  }
  
  public function getRemoteLockEvent()
  {
    return $this->remoteLockEvent;
  }
  
  public function setStopLostModeUserAttemptEvent(StopLostModeUserAttemptEvent $stopLostModeUserAttemptEvent)
  {
    $this->stopLostModeUserAttemptEvent = $stopLostModeUserAttemptEvent;
  }
  
  public function getStopLostModeUserAttemptEvent()
  {
    return $this->stopLostModeUserAttemptEvent;
  }
  
  public function setWipeFailureEvent(WipeFailureEvent $wipeFailureEvent)
  {
    $this->wipeFailureEvent = $wipeFailureEvent;
  }
  
  public function getWipeFailureEvent()
  {
    return $this->wipeFailureEvent;
  }
}


class_alias(UsageLogEvent::class, 'Google_Service_AndroidManagement_UsageLogEvent');
