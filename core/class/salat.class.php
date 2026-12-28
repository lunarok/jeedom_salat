<?php

/* This file is part of Jeedom.
*
* Jeedom is free software: you can redistribute it and/or modify
* it under the terms of the GNU General Public License as published by
* the Free Software Foundation, either version 3 of the License, or
* (at your option) any later version.
*
* Jeedom is distributed in the hope that it will be useful,
* but WITHOUT ANY WARRANTY; without even the implied warranty of
* MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
* GNU General Public License for more details.
*
* You should have received a copy of the GNU General Public License
* along with Jeedom. If not, see <http://www.gnu.org/licenses/>.
*/

/* * ***************************Includes********************************* */
require_once dirname(__FILE__) . '/../../../../core/php/core.inc.php';

class salat extends eqLogic {

  public static $_widgetPossibility = array('custom' => true);

  public static function cronHourly() {
    if (date('G')  == 3) {
      foreach (eqLogic::byType('salat') as $salat) {
        if (null !== ($salat->getConfiguration('geoloc', ''))) {
          log::add('salat', 'info', 'Calcul des horaires');
          $salat->getInformations();
        }
      }
    }
  }

  public static function start() {
    foreach (eqLogic::byType('salat') as $salat) {
      if (null !== ($salat->getConfiguration('geoloc', ''))) {
        log::add('salat', 'info', 'Calcul des horaires');
        $salat->getInformations();
      }
    }

  }

  public function preUpdate() {
    if ($this->getConfiguration('fajr') == '') {
      throw new Exception(__('L angle fajr ne peut être vide',__FILE__));
    }
    if ($this->getConfiguration('isha') == '') {
      throw new Exception(__('L angle isha ne peut être vide',__FILE__));
    }
    if ($this->getConfiguration('method') == '') {
      throw new Exception(__('La méthode ne peut être vide',__FILE__));
    }
    if ($this->getConfiguration('madzab') == '') {
      throw new Exception(__('Le madzab ne peut être vide',__FILE__));
    }
    if ($this->getConfiguration('uoif') == '') {
      throw new Exception(__('UOIF ne peut être vide',__FILE__));
    }
  }

  public function checkCmdOk($_id, $_name, $_subtype, $_repeat) {
      $salatCmd = salatCmd::byEqLogicIdAndLogicalId($this->getId(),$_id);
      if (!is_object($salatCmd)) {
          log::add('stock', 'debug', 'Création de la commande ' . $_id);
          $salatCmd = new salatCmd();
          $salatCmd->setName(__($_name, __FILE__));
          $salatCmd->setEqLogic_id($this->id);
          $salatCmd->setEqType('salat');
          $salatCmd->setLogicalId($_id);
          $salatCmd->setType('info');
          $salatCmd->setSubType($_subtype);
      }
      if ($_repeat == 1) {
          $salatCmd->setConfiguration('repeatEventManagement','always');
      }
      $salatCmd->save();
  }

  public function postUpdate() {
      $this->checkCmdOk('imsak', 'Imsak', 'numeric', 1);
      $this->checkCmdOk('fajr', 'Fajr', 'numeric', 1);
      $this->checkCmdOk('sahur', 'Sahur', 'numeric', 1);
      $this->checkCmdOk('shurooq', 'Shurooq', 'numeric', 1);
      $this->checkCmdOk('dhuhr', 'Dhuhr', 'numeric', 1);
      $this->checkCmdOk('asr', 'Asr', 'numeric', 1);
      $this->checkCmdOk('premaghrib', 'Pre Maghrib', 'numeric', 1);
      $this->checkCmdOk('maghrib', 'Maghrib', 'numeric', 1);
      $this->checkCmdOk('isha', 'Isha', 'numeric', 1);
      $this->checkCmdOk('imsak1', 'Imsak +1', 'numeric', 1);
      $this->checkCmdOk('fajr1', 'Fajr +1', 'numeric', 1);
      $this->checkCmdOk('qibla', 'Qibla', 'string', 0);
      $this->checkCmdOk('date', 'Date', 'string', 0);
      $this->checkCmdOk('date1', 'Date +1', 'string', 0);
      $this->checkCmdOk('day', 'Jour', 'numeric', 0);
      $this->checkCmdOk('month', 'Mois', 'numeric', 0);
      $this->checkCmdOk('event', 'Evènement', 'string', 0);
      $this->checkCmdOk('event1', 'Evènement +1', 'string', 0);
      $this->checkCmdOk('nexttext', 'Prochaine Prière', 'string', 0);
      $this->checkCmdOk('nexttime', 'Prochaine Prière Heure', 'numeric', 0);
      $this->checkCmdOk('muharam', 'Nouvelle Année', 'string', 0);
      $this->checkCmdOk('ashura', 'Ashura', 'string', 0);
      $this->checkCmdOk('mawlid', 'Mawlid an Nabi', 'string', 0);
      $this->checkCmdOk('miraj', 'Isra Miraj', 'string', 0);
      $this->checkCmdOk('ramadan', 'Début du Ramadan', 'string', 0);
      $this->checkCmdOk('fitr', 'Aid al Fitr', 'string', 0);
      $this->checkCmdOk('arafat', 'Jour Arafat', 'string', 0);
      $this->checkCmdOk('ada', 'Aid al Adha', 'string', 0);
      $eqlogicCmd = salatCmd::byEqLogicIdAndLogicalId($this->getId(),'refresh');
      if (!is_object($eqlogicCmd)) {
          $eqlogicCmd = new salatCmd();
          $eqlogicCmd->setName(__('Rafraichir', __FILE__));
          $eqlogicCmd->setEqLogic_id($this->getId());
          $eqlogicCmd->setLogicalId('refresh');
          $eqlogicCmd->setType('action');
          $eqlogicCmd->setSubType('other');
          $eqlogicCmd->save();
      }
      $this->getInformations();
  }

  public static function run($_options) {
    log::add('salat', 'debug', 'Cron : ' . $_options['salat_id'] . ' ' . $_options['next'] . ' ' . $_options['time']);
    $salat = salat::byId($_options['salat_id']);
    $nexttext = salatCmd::byEqLogicIdAndLogicalId($salat->getId(),'nexttext');
    $nexttext->setConfiguration('value', $_options['next']);
    $nexttext->save();
    $nexttext->event($_options['next']);
    $nexttime = salatCmd::byEqLogicIdAndLogicalId($salat->getId(),'nexttime');
    $nexttime->setConfiguration('value', $_options['time']);
    $nexttime->save();
    $nexttime->event($_options['time']);

  }

  public function toHtml($_version = 'dashboard') {
    $replace = $this->preToHtml($_version);
    if (!is_array($replace)) {
      return $replace;
    }
    $version = jeedom::versionAlias($_version);

    foreach ($this->getCmd('info') as $cmd) {
      $replace['#' . $cmd->getLogicalId() . '_history#'] = '';
      $replace['#' . $cmd->getLogicalId() . '_id#'] = $cmd->getId();
      $replace['#' . $cmd->getLogicalId() . '#'] = $cmd->execCmd();
      $replace['#' . $cmd->getLogicalId() . '_collect#'] = $cmd->getCollectDate();
      if ($cmd->getIsHistorized() == 1) {
        $replace['#' . $cmd->getLogicalId() . '_history#'] = 'history cursor';
      }
    }

    $collect = $this->getCmd(null, 'imsak');
    $replace['#collectDate#'] = $collect->getCollectDate();

    $imsak = $this->getCmd(null,'imsak');
    $replace['#imsak#'] = (is_object($imsak)) ? substr_replace($imsak->execCmd(),':',-2,0) : '';
    $fajr = $this->getCmd(null,'fajr');
    $replace['#fajr#'] = (is_object($fajr)) ? substr_replace($fajr->execCmd(),':',-2,0) : '';
    $shurooq = $this->getCmd(null,'shurooq');
    $replace['#shurooq#'] = (is_object($shurooq)) ? substr_replace($shurooq->execCmd(),':',-2,0) : '';
    $dhuhr = $this->getCmd(null,'dhuhr');
    $replace['#dhuhr#'] = (is_object($dhuhr)) ? substr_replace($dhuhr->execCmd(),':',-2,0) : '';
    $asr = $this->getCmd(null,'asr');
    $replace['#asr#'] = (is_object($asr)) ? substr_replace($asr->execCmd(),':',-2,0) : '';
    $maghrib = $this->getCmd(null,'maghrib');
    $replace['#maghrib#'] = (is_object($maghrib)) ? substr_replace($maghrib->execCmd(),':',-2,0) : '';
    $isha = $this->getCmd(null,'isha');
    $replace['#isha#'] = (is_object($isha)) ? substr_replace($isha->execCmd(),':',-2,0) : '';
    $imsak1 = $this->getCmd(null,'imsak1');
    $replace['#imsak1#'] = (is_object($imsak1)) ? substr_replace($imsak1->execCmd(),':',-2,0) : '';
    $fajr1 = $this->getCmd(null,'fajr1');
    $replace['#fajr1#'] = (is_object($fajr1)) ? substr_replace($fajr1->execCmd(),':',-2,0) : '';
    $date = $this->getCmd(null,'date');
    $replace['#date#'] = (is_object($date)) ? $date->execCmd() : '';
    $qibla = $this->getCmd(null,'qibla');
    $replace['#qibla#'] = (is_object($qibla)) ? $qibla->execCmd() : '0';
    $replace['#qiblaid#'] = is_object($qibla) ? $qibla->getId() : '';
    $event = $this->getCmd(null,'event');
    $replace['#event#'] = (is_object($event)) ? $event->execCmd() : '';
    $next = $this->getCmd(null,'nexttime');
    $replace['#next#'] = (is_object($next)) ? substr_replace($next->execCmd(),':',-2,0) : '';
    $nextt = $this->getCmd(null,'nexttext');
    $replace['#nextt#'] = (is_object($nextt)) ? $nextt->execCmd() : '';
    $refresh = $this->getCmd(null, 'refresh');
    $replace['#refresh#'] = is_object($refresh) ? $refresh->getId() : '';

    return $this->postToHtml($_version, template_replace($replace, getTemplate('core', $version, 'salat', 'salat')));
  }

  /**
   * Décale une heure au format Gi (ex : 733 pour 7h33) d'un nombre de minutes
   */
  public static function shiftTime($_time, $_minutes) {
    return date('Gi', strtotime(sprintf('%+d', $_minutes) . ' minutes', strtotime(substr_replace($_time, ':', -2, 0))));
  }

  /**
   * Extrait les horaires de la sortie d'ipraytime.
   * Lecture par libellé et non par numéro de ligne : selon la locale, ipraytime n'affiche pas
   * les lignes contenant le caractère ° (latitude, longitude, qibla).
   */
  public static function parsePrayTime($_lines) {
    $return = array('qibla' => '');
    foreach ($_lines as $line) {
      if (preg_match('/^\s*\[\s*\d+-\s*\d+-\d+\](.*)$/', $line, $match)) {
        if (preg_match_all('/(\d{1,2}):(\d{2})/', $match[1], $times) == 6) {
          foreach (array('fajr', 'shurooq', 'dhuhr', 'asr', 'maghrib', 'isha') as $i => $name) {
            $return[$name] = $times[1][$i] . $times[2][$i];
          }
        }
      } elseif (preg_match("/^(Today's Imsaak|Tomorrow's Imsaak|Tomorrow's Fajr)\s*:\s*(\d{1,2}):(\d{2})/", $line, $match)) {
        $names = array("Today's Imsaak" => 'imsak', "Tomorrow's Imsaak" => 'imsak1', "Tomorrow's Fajr" => 'fajr1');
        $return[$names[$match[1]]] = $match[2] . $match[3];
      } elseif (preg_match('/^\s*Qibla\s*:\s*(\d+)/', $line, $match)) {
        $return['qibla'] = $match[1];
      }
    }
    return $return;
  }

  /**
   * Cherche l'évènement du jour dans la sortie d'idate
   */
  public static function parseEvent($_lines) {
    foreach ($_lines as $line) {
      if (preg_match('/Event on this Day\s*:\s*(.+)$/', $line, $match)) {
        return trim($match[1]);
      }
    }
    return 'Aucun';
  }

  public function getInformations() {
      if (in_array($this->getConfiguration('geoloc', 'none'), array('none', ''))) {
          return;
      }
      if ($this->getConfiguration('geoloc') == 'jeedom') {
            $geoloctab[0] = config::byKey('info::latitude');
            $geoloctab[1] = config::byKey('info::longitude');
        } else {
            $geotrav = eqLogic::byId($this->getConfiguration('geoloc'));
            if (!(is_object($geotrav) && $geotrav->getEqType_name() == 'geotrav')) {
                return;
            }
            $geolocval = geotravCmd::byEqLogicIdAndLogicalId($this->getConfiguration('geoloc'),'location:coordinate')->execCmd();
            $geoloctab = explode(',', trim($geolocval));
        }
    $method = $this->getConfiguration('method', '');
    $madzab = $this->getConfiguration('madzab', '');
    $fajr = $this->getConfiguration('fajr', '');
    $isha = $this->getConfiguration('isha', '');
    if (date('I', time())) {
        $dst = 1;
    } else {
        $dst = 0;
    }
    $uoif = $this->getConfiguration('uoif', '');

    log::add('salat', 'debug', 'Configuration : coordinate ' . implode(',', $geoloctab) . ' methode ' . $method . ' madzab ' . $madzab . ' fajr ' . $fajr . ' isha ' . $isha . ' dst ' . $dst);

    exec('LC_ALL=C.UTF-8 ipraytime --latitude '.escapeshellarg(trim($geoloctab[0])).' --longitude '.escapeshellarg(trim($geoloctab[1])).' -a '.escapeshellarg($method).' --fajrangle '.escapeshellarg($fajr).' --ishaangle '.escapeshellarg($isha).' --dst '.escapeshellarg($dst), $itools);
    $times = self::parsePrayTime($itools);
    foreach (array('fajr', 'shurooq', 'dhuhr', 'asr', 'maghrib', 'isha', 'imsak', 'imsak1', 'fajr1') as $name) {
      if (!isset($times[$name])) {
        log::add('salat', 'error', __('Horaires illisibles, vérifiez que le paquet itools est installé et que la configuration est correcte', __FILE__));
        log::add('salat', 'debug', 'ipraytime : ' . print_r($itools, true));
        return;
      }
    }
    $result = $times;
    //ajustement de 5mn pour UOIF, seulement si demandé
    if (trim($uoif) == '1') {
      $result['fajr'] = self::shiftTime($times['fajr'], -5);
      $result['maghrib'] = self::shiftTime($times['maghrib'], 5);
      $result['isha'] = self::shiftTime($times['isha'], 5);
      $result['fajr1'] = self::shiftTime($times['fajr1'], -5);
    }
    $result['sahur'] = self::shiftTime($result['fajr'], -intval($this->getConfiguration('sahur', 0)));
    $result['premaghrib'] = self::shiftTime($result['maghrib'], -intval($this->getConfiguration('premaghrib', 0)));

    exec('idate --simple', $idate);
    if (!isset($idate[0])) {
      log::add('salat', 'error', __('Date hégirienne illisible, vérifiez que le paquet itools est installé', __FILE__));
      return;
    }
    $date = trim($idate[0]);
    $result['date'] = $date;

    $result['event'] = self::parseEvent($idate);

    $detail = explode('/', $date);
    $result['day'] = trim($detail[0]);
    $result['month'] = trim($detail[1]);
    $details = explode(' A.H', $detail[2]);
    $annee = trim($details[0]);
    $annee1 = $annee + 1;
    $compared = $result['month'] . $result['day'];
    $date = $annee1 . '0101';
    exec("idate --hijri $date --simple | awk -F 'A.D' '{print $1}'",$rmuharam);
    $result['muharam'] = str_replace(' ', '', $rmuharam[0]);
    if ($result['month'] == 1 && $result['day'] < 10) {
      $date = $annee . '0110';
    } else {
      $date = $annee1 . '0110';
    }
    exec("idate --hijri $date --simple | awk -F 'A.D' '{print $1}'",$rashura);
    $result['ashura'] = str_replace(' ', '', $rashura[0]);
    if ($result['month'] < 3 || ($result['month'] == 3 && $result['day'] < 12)) {
      $date = $annee . '0312';
    } else {
      $date = $annee1 . '0312';
    }
    exec("idate --hijri $date --simple | awk -F 'A.D' '{print $1}'",$rmawlid);
    $result['mawlid'] = str_replace(' ', '', $rmawlid[0]);
    if ($result['month'] < 7 || ($result['month'] == 7 && $result['day'] < 27)) {
      $date = $annee . '0727';
    } else {
      $date = $annee1 . '0727';
    }
    exec("idate --hijri $date --simple | awk -F 'A.D' '{print $1}'",$rmiraj);
    $result['miraj'] = str_replace(' ', '', $rmiraj[0]);
    if ($result['month'] < 9) {
      $date = $annee . '0901';
    } else {
      $date = $annee1 . '0901';
    }
    exec("idate --hijri $date --simple | awk -F 'A.D' '{print $1}'",$rramadan);
    $result['ramadan'] = str_replace(' ', '', $rramadan[0]);
    if ($result['month'] < 10) {
      $date = $annee . '1001';
    } else {
      $date = $annee1 . '1001';
    }
    exec("idate --hijri $date --simple | awk -F 'A.D' '{print $1}'",$rfitr);
    $result['fitr'] = str_replace(' ', '', $rfitr[0]);
    if ($result['month'] < 12 || ($result['month'] == 12 && $result['day'] < 9)) {
      $date = $annee . '1209';
    } else {
      $date = $annee1 . '1209';
    }
    exec("idate --hijri $date --simple | awk -F 'A.D' '{print $1}'",$rarafat);
    $result['arafat'] = str_replace(' ', '', $rarafat[0]);
    if ($result['month'] < 12 || ($result['month'] == 12 && $result['day'] < 10)) {
      $date = $annee . '1210';
    } else {
      $date = $annee1 . '1210';
    }
    exec("idate --hijri $date --simple | awk -F 'A.D' '{print $1}'",$rada);
    $result['ada'] = str_replace(' ', '', $rada[0]);

    $tomorrow = mktime(0, 0, 0, date("m"), date("d")+1, date("y"));
    $tom1 = date("Ymd", $tomorrow);
    exec('idate --simple --gregorian ' . $tom1, $idate1);
    $date1 = trim($idate1[0]);
    $result['date1'] = $date1;
    $result['event1'] = self::parseEvent($idate1);

    $actual = date('Hi');

    if (intval($result['isha']) <= $actual) {
      $result['nexttime'] = $result['fajr1'];
      $result['nexttext'] = 'Fajr';
    } elseif (intval($result['maghrib']) <= $actual) {
      $result['nexttime'] = $result['isha'];
      $result['nexttext'] = 'Isha';
    } elseif (intval($result['asr']) <= $actual) {
      $result['nexttime'] = $result['maghrib'];
      $result['nexttext'] = 'Maghrib';
    } elseif (intval($result['dhuhr']) <= $actual) {
      $result['nexttime'] = $result['asr'];
      $result['nexttext'] = 'Asr';
    } elseif (intval($result['fajr']) <= $actual) {
      $result['nexttime'] = $result['dhuhr'];
      $result['nexttext'] = 'Dhuhr';
    } else {
      $result['nexttime'] = $result['fajr'];
      $result['nexttext'] = 'Fajr';
    }

    log::add('salat', 'debug', 'result ' . print_r($result,true));

    foreach ($this->getCmd('info') as $cmd) {
        $this->checkAndUpdateCmd($cmd->getLogicalId(), $result[$cmd->getLogicalId()]);
        if ($cmd->getLogicalId() == 'fajr') {
            $cron = cron::byClassAndFunction('salat', 'run', array('salat_id' => intval($this->getId()),'time' => $result['dhuhr'],'next' => 'Dhuhr'));
            if (!is_object($cron)) {
              $cron = new cron();
              $cron->setClass('salat');
              $cron->setFunction('run');
              $cron->setOption(array('salat_id' => intval($this->getId()),'time' => $result['dhuhr'],'next' => 'Dhuhr'));
            }
            $next = strtotime(substr_replace($result['fajr'],':',-2,0));
            $cron->setSchedule(date('i', $next) . ' ' . date('H', $next) . ' ' . date('d', $next) . ' ' . date('m', $next) . ' * ' . date('Y', $next));
          $cron->setOnce(1);
            $cron->save();
        }
        if ($cmd->getLogicalId() == 'dhuhr') {
            $cron = cron::byClassAndFunction('salat', 'run', array('salat_id' => intval($this->getId()),'time' => $result['asr'],'next' => 'Asr'));
            if (!is_object($cron)) {
              $cron = new cron();
              $cron->setClass('salat');
              $cron->setFunction('run');
              $cron->setOption(array('salat_id' => intval($this->getId()),'time' => $result['asr'],'next' => 'Asr'));
            }
            $next = strtotime(substr_replace($result['dhuhr'],':',-2,0));
            $cron->setSchedule(date('i', $next) . ' ' . date('H', $next) . ' ' . date('d', $next) . ' ' . date('m', $next) . ' * ' . date('Y', $next));
          $cron->setOnce(1);
            $cron->save();
        }
        if ($cmd->getLogicalId() == 'asr') {
            $cron = cron::byClassAndFunction('salat', 'run', array('salat_id' => intval($this->getId()),'time' => $result['maghrib'],'next' => 'Maghrib'));
            if (!is_object($cron)) {
              $cron = new cron();
              $cron->setClass('salat');
              $cron->setFunction('run');
              $cron->setOption(array('salat_id' => intval($this->getId()),'time' => $result['maghrib'],'next' => 'Maghrib'));
            }
            $next = strtotime(substr_replace($result['asr'],':',-2,0));
            $cron->setSchedule(date('i', $next) . ' ' . date('H', $next) . ' ' . date('d', $next) . ' ' . date('m', $next) . ' * ' . date('Y', $next));
          $cron->setOnce(1);
            $cron->save();
        }
        if ($cmd->getLogicalId() == 'maghrib') {
            $cron = cron::byClassAndFunction('salat', 'run', array('salat_id' => intval($this->getId()),'time' => $result['isha'],'next' => 'Isha'));
            if (!is_object($cron)) {
              $cron = new cron();
              $cron->setClass('salat');
              $cron->setFunction('run');
              $cron->setOption(array('salat_id' => intval($this->getId()),'time' => $result['isha'],'next' => 'Isha'));
            }
            $next = strtotime(substr_replace($result['maghrib'],':',-2,0));
            $cron->setSchedule(date('i', $next) . ' ' . date('H', $next) . ' ' . date('d', $next) . ' ' . date('m', $next) . ' * ' . date('Y', $next));
          $cron->setOnce(1);
            $cron->save();
        }
        if ($cmd->getLogicalId() == 'isha') {
            $cron = cron::byClassAndFunction('salat', 'run', array('salat_id' => intval($this->getId()),'time' => $result['fajr1'],'next' => 'Fajr'));
            if (!is_object($cron)) {
              $cron = new cron();
              $cron->setClass('salat');
              $cron->setFunction('run');
              $cron->setOption(array('salat_id' => intval($this->getId()),'time' => $result['fajr1'],'next' => 'Fajr'));
            }
            $next = strtotime(substr_replace($result['isha'],':',-2,0));
            $cron->setSchedule(date('i', $next) . ' ' . date('H', $next) . ' ' . date('d', $next) . ' ' . date('m', $next) . ' * ' . date('Y', $next));
          $cron->setOnce(1);
            $cron->save();
        }
    }

    $this->refreshWidget();
  }

}

class salatCmd extends cmd {

  public function execute($_options = null) {
        if ($this->getLogicalId() == 'refresh') {
            $eqLogic = $this->getEqLogic();
            $eqLogic->getInformations();
        } 
    }

}

?>
