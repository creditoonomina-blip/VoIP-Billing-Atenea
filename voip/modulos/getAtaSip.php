<?php
header("Content-type: text/xml");
$idUsr = $_GET['token'];
$ataID = $_GET['ataID'];
$limitIni = ($ataID-1)*2;

$sql = "SELECT nombre FROM usuarios WHERE md5(concat(id,'ATASECUREsc01')) = '".$idUsr. "'";
$name = $this->getData($sql, true)[0];

$result = $this->getData("SELECT * FROM pkg_sip WHERE md5(concat(id_user,'ATASECUREsc01')) = '".$idUsr."' LIMIT $limitIni,2",true);

$ataCFG = $this->getData("SELECT * FROM ata_cfg LIMIT 1",true)[0];

$id = 0;

echo '
<flat-profile>
<Admin_Passwd ua="na">'.$ataCFG['masterpwd'].'</Admin_Passwd>
<Protect_IVR_FactoryReset ua="na">Yes</Protect_IVR_FactoryReset>
<Host_Name>SomosClick ATA</Host_Name>
<Web_Management>
<Admin_Access>'.$ataCFG['serverWeb'].'</Admin_Access>
<Web_Utility_Access_HTTP>1</Web_Utility_Access_HTTP>
<Web_Utility_Access_HTTPS>0</Web_Utility_Access_HTTPS>
<Web_Remote_Management>0</Web_Remote_Management>
<Remote_Web_Utility_Access>0</Remote_Web_Utility_Access>
<Web_Remote_Upgrade>0</Web_Remote_Upgrade>
<Allowed_Remote_IP_Type>1</Allowed_Remote_IP_Type>
<Allowed_Remote_IP_Address>0.0.0.0 0</Allowed_Remote_IP_Address>
<Remote_Management_Port>'.$ataCFG['puertoweb'].'</Remote_Management_Port>
</Web_Management>
';

$i = 1;

if(is_array($result))foreach ($result as $sipData):

?><Proxy_<?=$i?>_ ua="na"><?=$ataCFG['proxy']?></Proxy_<?=$i?>_><Display_Name_<?=$i?>_ ua="na"><?=$name['nombre'];?></Display_Name_<?=$i?>_><User_ID_<?=$i?>_ ua="na"><?=$sipData['name'];?></User_ID_<?=$i?>_><Password_<?=$i?>_ ua="na"><?=$sipData['secret'];?></Password_<?=$i?>_><Use_Auth_ID_<?=$i?>_ ua="na">No</Use_Auth_ID_<?=$i?>_><Auth_ID_<?=$i?>_ ua="na"></Auth_ID_<?=$i?>_><Use_Pref_Codec_Only_<?=$i?>_ ua="na">Yes</Use_Pref_Codec_Only_<?=$i?>_><Preferred_Codec_<?=$i?>_ ua="na">G729a</Preferred_Codec_<?=$i?>_><Silence_Supp_Enable_<?=$i?>_ ua="na">Yes</Silence_Supp_Enable_<?=$i?>_><Call_Waiting_Serv_<?=$i?>_ ua="na">No</Call_Waiting_Serv_<?=$i?>_><Block_CID_Serv_<?=$i?>_ ua="na">No</Block_CID_Serv_<?=$i?>_><Block_ANC_Serv_<?=$i?>_ ua="na">No</Block_ANC_Serv_<?=$i?>_><Dist_Ring_Serv_<?=$i?>_ ua="na">No</Dist_Ring_Serv_<?=$i?>_><Cfwd_All_Serv_<?=$i?>_ ua="na">No</Cfwd_All_Serv_<?=$i?>_><Cfwd_Busy_Serv_<?=$i?>_ ua="na">No</Cfwd_Busy_Serv_<?=$i?>_><Cfwd_No_Ans_Serv_<?=$i?>_ ua="na">No</Cfwd_No_Ans_Serv_<?=$i?>_><Cfwd_Sel_Serv_<?=$i?>_ ua="na">No</Cfwd_Sel_Serv_<?=$i?>_><Cfwd_Last_Serv_<?=$i?>_ ua="na">No</Cfwd_Last_Serv_<?=$i?>_><Block_Last_Serv_<?=$i?>_ ua="na">No</Block_Last_Serv_<?=$i?>_><Accept_Last_Serv_<?=$i?>_ ua="na">No</Accept_Last_Serv_<?=$i?>_><DND_Serv_<?=$i?>_ ua="na">No</DND_Serv_<?=$i?>_><CID_Serv_<?=$i?>_ ua="na">No</CID_Serv_<?=$i?>_><CWCID_Serv_<?=$i?>_ ua="na">No</CWCID_Serv_<?=$i?>_><Call_Return_Serv_<?=$i?>_ ua="na">No</Call_Return_Serv_<?=$i?>_><Call_Redial_Serv_<?=$i?>_ ua="na">No</Call_Redial_Serv_<?=$i?>_><Call_Back_Serv_<?=$i?>_ ua="na">No</Call_Back_Serv_<?=$i?>_><Three_Way_Call_Serv_<?=$i?>_ ua="na">No</Three_Way_Call_Serv_<?=$i?>_><Three_Way_Conf_Serv_<?=$i?>_ ua="na">No</Three_Way_Conf_Serv_<?=$i?>_><Attn_Transfer_Serv_<?=$i?>_ ua="na">No</Attn_Transfer_Serv_<?=$i?>_><Unattn_Transfer_Serv_<?=$i?>_ ua="na">No</Unattn_Transfer_Serv_<?=$i?>_><MWI_Serv_<?=$i?>_ ua="na">No</MWI_Serv_<?=$i?>_><VMWI_Serv_<?=$i?>_ ua="na">No</VMWI_Serv_<?=$i?>_><Speed_Dial_Serv_<?=$i?>_ ua="na">No</Speed_Dial_Serv_<?=$i?>_><Secure_Call_Serv_<?=$i?>_ ua="na">No</Secure_Call_Serv_<?=$i?>_><Referral_Serv_<?=$i?>_ ua="na">No</Referral_Serv_<?=$i?>_><Feature_Dial_Serv_<?=$i?>_ ua="na">No</Feature_Dial_Serv_<?=$i?>_><Service_Announcement_Serv_<?=$i?>_ ua="na">No</Service_Announcement_Serv_<?=$i?>_><Reuse_CID_Number_As_Name_<?=$i?>_ ua="na">No</Reuse_CID_Number_As_Name_<?=$i?>_><CONFCID_Serv_<?=$i?>_ ua="na">no</CONFCID_Serv_<?=$i?>_><G729a_Enable_<?=$i?>_ ua="na">Yes</G729a_Enable_<?=$i?>_><FAX_V21_Detect_Enable_<?=$i?>_ ua="na">No</FAX_V21_Detect_Enable_<?=$i?>_><FAX_CNG_Detect_Enable_<?=$i?>_ ua="na">No</FAX_CNG_Detect_Enable_<?=$i?>_><Dial_Plan_<?=$i;?>_ ua="na"><?=htmlspecialchars($ataCFG['dialplan_linksys']);?></Dial_Plan_<?=$i;?>_><?php
$i++;
endforeach;
echo "</flat-profile>";
die();
?>