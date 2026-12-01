<?php
declare(strict_types=1);

$shared = require __DIR__ . '/shared_snippets.php';

return [
    'id'          => 'icare',
    'section_num' => '8',
    'name'        => 'i-Care JKN / Rekam Medis',
    'tagline'     => 'Riwayat Pelayanan i-Care (FKRTL/FKTP), Insert e-Rekam Medis (GZip + AES), dan Skema HL7 FHIR.',
    'icon'        => 'file-medical',
    'accent'      => '#2563EB',
    'base_url'    => 'https://apijkn-dev.bpjs-kesehatan.go.id/ihs_dev',
    'auth_type'   => 'hmac',
    'auth_label'  => 'HMAC-SHA256 · GZip+AES · HL7 FHIR',
    'pages'       => [
        [
            'id'        => 'icare-jkn',
            'code'      => '8.1',
            'title'     => 'i-Care — Katalog iCare JKN',
            'type'      => 'endpoints',
            'summary'   => 'API validasi dan pembukaan tautan riwayat pelayanan pasien i-Care JKN untuk FKRTL (Rumah Sakit) dan FKTP (Puskesmas/Klinik). Base URL: https://apijkn-dev.bpjs-kesehatan.go.id/ihs_dev.',
            'endpoints' => [
                [
                    'id'           => 'icare-fkrtl-validate',
                    'code'         => '8.1.1',
                    'title'        => 'i-Care FKRTL',
                    'method'       => 'POST',
                    'url'          => '{BASE URL}/{Service Name}/api/rs/validate',
                    'summary'      => 'API Data Riwayat Pelayanan i-Care untuk FKRTL (RS), menghasilkan URL riwayat pelayanan bertoken.',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['Perlu Dekripsi'],
                    'request'      => <<<'JSON'
{ "param": "2200009338321", "kodedokter": 11111 }
JSON,
                    'request_spec' => <<<'JSON'
{ "param": "{nomorkartu}", "kodedokter": "{kodedokter (integer)}" }
JSON,
                    'response'     => <<<'JSON'
{
  "response": {
    "url": "https://dvlp.bpjs-kesehatan.go.id/ihs/history?token=e6b610b4-2960-46a3-8420-de879756dce3"
  },
  "metaData": { "code": 200, "message": "Sukses" }
}
JSON,
                ],
                [
                    'id'           => 'icare-fktp-validate',
                    'code'         => '8.1.2',
                    'title'        => 'i-Care FKTP',
                    'method'       => 'POST',
                    'url'          => '{BASE URL}/{Service Name}/api/pcare/validate',
                    'summary'      => 'API Data Riwayat Pelayanan i-Care untuk FKTP (membutuhkan header X-authorization Base64 PCare).',
                    'content_type' => 'application/json',
                    'format'       => 'JSON',
                    'badges'       => ['Perlu Dekripsi'],
                    'request'      => <<<'JSON'
{ "param": "2200009338321" }
JSON,
                    'request_spec' => <<<'JSON'
{ "param": "{nomorkartu}" }
JSON,
                    'response'     => <<<'JSON'
{
  "response": {
    "url": "https://dvlp.bpjs-kesehatan.go.id/ihs/history?token=e6b610b4-2960-46a3-8420-de879756dce3"
  },
  "metaData": { "code": 200, "message": "Sukses" }
}
JSON,
                ],
            ],
        ],
        [
            'id'        => 'insert-rekam-medis',
            'code'      => '8.2',
            'title'     => 'Insert Rekam Medis',
            'type'      => 'endpoints',
            'summary'   => 'Pengiriman dokumen e-Rekam Medis (HL7 FHIR Bundle) yang telah dikompresi GZip dan dienkripsi AES-256-CBC. Base URL: https://apijkn-dev.bpjs-kesehatan.go.id/erekammedis_dev.',
            'endpoints' => [
                [
                    'id'           => 'erekammedis-insert',
                    'code'         => '8.2.1',
                    'title'        => 'Insert Medical Record',
                    'method'       => 'POST',
                    'url'          => 'https://apijkn-dev.bpjs-kesehatan.go.id/erekammedis_dev/eclaim/rekammedis/insert',
                    'summary'      => 'Mengirimkan data rekam medis elektronik (dataMR terkompresi GZip & terenkripsi AES-256-CBC).',
                    'content_type' => 'text/plain',
                    'format'       => 'JSON',
                    'request'      => <<<'JSON'
{
  "request": {
    "noSep": "1111R0010921V014299",
    "jnsPelayanan": "2",
    "bulan": "1",
    "tahun": "2019",
    "dataMR": "H26BDFZDZmDXtKKLdFXZ+N5V2UKc9XDEzawZtVP0ZXDEkCuNATLUjJtC5p/PDA/IVD4f4EhsKoSXwNJasH3ZeX9HU150JOpc..."
  }
}
JSON,
                    'request_spec' => <<<'JSON'
{
  "request": {
    "noSep": "{nomor SEP}",
    "jnsPelayanan": "{jenis pelayanan = 1. r.inap, 2. r.jalan}",
    "bulan": "{bulan}",
    "tahun": "{tahun}",
    "dataMR": "{encrypt GZIP dengan key = consid + secretkey + koders}"
  }
}
JSON,
                    'response'     => [
                        [
                            'label' => 'Sukses (200)',
                            'json'  => <<<'JSON'
{ "metadata": { "code": "200", "message": "Sukses" }, "response": null }
JSON,
                        ],
                        [
                            'label' => 'Gagal (201)',
                            'json'  => <<<'JSON'
{ "metadata": { "code": "201", "message": "Data tidak ditemukan" }, "response": null }
JSON,
                        ],
                    ],
                    'notes'        => [
                        'Cara generate dataMR: (1) Compress JSON HL7 FHIR Bundle dengan GZip; (2) Encrypt hasil kompresi dengan AES-256-CBC memakai key consid + secretkey + koders.',
                        'Gunakan menu "Tools -> Enkripsi dataMR" pada aplikasi ini untuk menguji kompresi GZip + enkripsi AES-256-CBC secara langsung.',
                    ],
                ],
            ],
        ],
        [
            'id'      => 'medical-record-format',
            'code'    => '8.3',
            'title'   => 'Medical Record Format (HL7 FHIR)',
            'type'    => 'fhir',
            'summary' => 'Format JSON standar HL7 FHIR untuk dokumen e-Rekam Medis BPJS Kesehatan. Mencakup 11 resource: Bundle, Composition, Patient, Encounter, MedicationRequest, Practitioner, Organization, Condition, DiagnosticReport, Procedure, dan Device.',
            'tables'  => [
                [
                    'title'   => 'Section Composition (LOINC Codes)',
                    'columns' => ['Index', 'Title', 'LOINC Code'],
                    'rows'    => [
                        ['0', 'Reason for admission', '29299-5'],
                        ['1', 'Chief complaint', '10154-3'],
                        ['2', 'Admission diagnosis', '42347-5'],
                        ['4', 'Medications on Discharge', '75311-1 (Hospital discharge medications Narrative)'],
                        ['5', 'Plan of care', '18776-5'],
                        ['7', 'Known allergies', '48765-2'],
                    ],
                ],
            ],
            'fhir_resources' => [
                [
                    'id'      => 'fhir-bundle',
                    'code'    => '8.3.1',
                    'name'    => 'MR Bundle',
                    'ref_url' => 'https://www.hl7.org/fhir/bundle.html',
                    'summary' => 'Gabungan seluruh resource dalam dokumen rekam medis (resourceType: "Bundle", type: "document").',
                    'json'    => <<<'JSON'
{
  "resourceType": "Bundle",
  "id": "0901R001-1193709-34-19c94c1a-1b06-4716-a952-6127c45a09a8",
  "meta": { "lastUpdated": "2019-02-28 10:18:25" },
  "identifier": { "system": "sep", "value": "0901R0011218V047118" },
  "type": "document",
  "entry": [
    {
      "resource": {
        "resourceType": "Composition",
        "id": "0901R001-1193709-34-16f6a17f-f5c7-4f62-b418-f107dc8a89fb",
        "status": "final",
        "type": { "coding": [ { "system": "http://loinc.org", "code": "81218-0" } ], "text": "Discharge Summary" },
        "subject": { "reference": "Patient/0901R001-1193709-34-af125c4b-cd0f-4877-b76a-532a3656da97", "display": "NURUL" },
        "encounter": { "reference": "Encounter/0901R001-1193709-34-8d887b38-feb9-4edf-b818-c49336448c90" },
        "date": "2018-12-31 17:08:43",
        "author": [ { "reference": "Practitioner/0901R001-1193709-34-6b72e7ad-4be4-419c-9a21-36119e177c47", "display": "Harakiri, dr., SpA(K)" } ],
        "title": "Discharge Summary",
        "confidentiality": "N",
        "section": [
          { "title": "Reason for admission", "code": { "coding": [ { "system": "http://loinc.org", "code": "29299-5", "display": "Reason for visit Narrative" } ] }, "text": { "status": "additional", "div": "" } },
          { "title": "Chief complaint", "code": { "coding": [ { "system": "http://loinc.org", "code": "10154-3", "display": "Chief complaint Narrative" } ] }, "text": { "status": "additional", "div": "" } },
          { "title": "Admission diagnosis", "code": { "coding": [ { "system": "http://loinc.org", "code": "42347-5", "display": "Admission diagnosis Narrative" } ] }, "text": { "status": "additional", "div": "ANEMIA APLASTIK, HEMOROID INTERN," }, "entry": [ { "reference": "urn:uuid:541a72a8-df75-4484-ac89-ac4923f03b81" } ] },
          { "title": "Discharge diagnosis", "code": { "coding": [ { "system": "http://loinc.org", "code": "78375-3", "display": "Discharge diagnosis Narrative" } ] }, "text": { "status": "additional", "div": "Aplastic anaemia, unspecified, ANEMIA APLASTIK, HEMOROID INTERN, Internal haemorrhoids without complication," }, "entry": [ { "reference": "urn:uuid:541a72a8-df75-4484-ac89-ac4923f03b81" } ] },
          { "title": "Plan of care", "code": { "coding": [ { "system": "http://loinc.org", "code": "18776-5", "display": "Plan of care" } ] }, "text": { "status": "additional", "div": "" }, "mode": "working", "entry": [ { "reference": "MedicationRequest/124a6916-5d84-4b8c-b250-10cefb8e6e86" } ] },
          { "title": "Known allergies", "code": { "coding": [ { "system": "http://loinc.org", "code": "48765-2", "display": "Allergies and adverse reactions" } ] }, "text": { "status": "additional", "div": "" }, "entry": [ { "reference": "AllergyIntolerance/47600e0f-b6b5-4308-84b5-5dec157f7637" } ] }
        ]
      }
    }
  ]
}
JSON,
                ],
                [
                    'id'      => 'fhir-composition',
                    'code'    => '8.3.2',
                    'name'    => 'Composition',
                    'ref_url' => 'https://www.hl7.org/fhir/composition.html',
                    'summary' => 'Ringkasan pulang (Discharge Summary) yang menghubungkan Patient, Encounter, Author, dan seksi LOINC.',
                    'json'    => <<<'JSON'
{
  "resource": {
    "resourceType": "Composition",
    "id": "0901R001-1196708-1-e4d2ab1d-cb72-484d-87cb-5616882657d9",
    "status": "final",
    "type": { "coding": [ { "system": "http://loinc.org", "code": "81218-0" } ], "text": "Discharge Summary" },
    "subject": { "reference": "Patient/0901R001-1196708-1-af272919-8ed1-4aa2-8808-ece97328007c", "display": "BASNI" },
    "encounter": { "reference": "Encounter/0901R001-1196708-1-ef852407-45aa-43c7-b5e8-98d63b43c182" },
    "date": "2018-08-15 04:21:36",
    "author": [ { "reference": "Practitioner/0901R001-1196708-1-756a608c-2c33-4199-a773-63df905ac315", "display": "R. Aditya Wardhana, dr., SpBP-RE(K)" } ],
    "title": "Discharge Summary",
    "confidentiality": "N",
    "section": {
      "0": { "title": "Reason for admission", "code": { "coding": [ { "system": "http://loinc.org", "code": "29299-5", "display": "Reason for visit Narrative" } ] }, "text": { "status": "additional", "div": "" } },
      "1": { "title": "Chief complaint", "code": { "coding": [ { "system": "http://loinc.org", "code": "10154-3", "display": "Chief complaint Narrative" } ] }, "text": { "status": "additional", "div": "" } },
      "2": { "title": "Admission diagnosis", "code": { "coding": [ { "system": "http://loinc.org", "code": "42347-5", "display": "Admission diagnosis Narrative" } ] }, "text": { "status": "additional", "div": "LUKA BAKAR 52% TBSA," }, "entry": [ { "reference": "urn:uuid:541a72a8-df75-4484-ac89-ac4923f03b81" } ] },
      "4": { "title": "Medications on Discharge", "code": { "coding": [ { "system": "http://loinc.org", "code": "75311-1", "display": "Hospital discharge medications Narrative" } ] }, "text": { "status": "additional", "div": "(CLINDAMYCIN)CLINDAMYCIN CAPSULE 300 MG 10 CAP," }, "mode": "working", "entry": [ { "reference": "MedicationRequest/0901R001-1196708-1-ef852407-45aa-43c7-b5e8-98d63b43c182" } ] },
      "5": { "title": "Plan of care", "code": { "coding": [ { "system": "http://loinc.org", "code": "18776-5", "display": "Plan of care" } ] }, "text": { "status": "additional", "div": "" }, "mode": "working", "entry": [ { "reference": "MedicationRequest/124a6916-5d84-4b8c-b250-10cefb8e6e86" } ] },
      "7": { "title": "Known allergies", "code": { "coding": [ { "system": "http://loinc.org", "code": "48765-2", "display": "Allergies and adverse reactions" } ] }, "text": { "status": "additional", "div": "" }, "entry": [ { "reference": "AllergyIntolerance/47600e0f-b6b5-4308-84b5-5dec157f7637" } ] }
    }
  }
}
JSON,
                ],
                [
                    'id'      => 'fhir-patient',
                    'code'    => '8.3.3',
                    'name'    => 'Patient',
                    'ref_url' => 'https://www.hl7.org/fhir/patient.html',
                    'summary' => 'Identitas demografis pasien (No. RM, No. Kartu BPJS, NIK, nama, kontak, alamat).',
                    'json'    => <<<'JSON'
{
  "resource": {
    "resourceType": "Patient",
    "id": "0901R001-1196708-1-af272919-8ed1-4aa2-8808-ece97328007c",
    "identifier": [
      { "use": "usual", "type": { "coding": [ { "system": "http://hl7.org/fhir/v2/0203", "code": "MR" } ] }, "value": "429-83-94", "assigner": { "display": "RSUPN DR CIPTO" } },
      { "use": "official", "type": { "coding": [ { "system": "http://hl7.org/fhir/v2/0203", "code": "MB" } ] }, "value": "9901887833827", "assigner": { "display": "BPJS KESEHATAN" } },
      { "use": "official", "type": { "coding": [ { "system": "http://hl7.org/fhir/v2/0203", "code": "NNIDN" } ] }, "value": "3175098905951002", "assigner": { "display": "KEMENDAGRI" } }
    ],
    "active": true,
    "name": [ { "use": "official", "text": "BASONI" } ],
    "maritalStatus": { "coding": [ { "system": "http://hl7.org/fhir/v3/MaritalStatus", "code": "U" } ] },
    "telecom": [
      { "system": "phone", "value": "", "use": "work" },
      { "system": "phone", "value": "021773842888", "use": "mobile" },
      { "system": "phone", "value": "TDK ADA", "use": "home" }
    ],
    "gender": "male",
    "birthDate": "1995-05-15",
    "deceasedBoolean": false,
    "address": [
      { "line": [ "JL JAYA NO. 119 RT 10000 RW 003" ], "city": "", "district": "PULO GADING", "state": "", "postalCode": "1311260", "text": "JL JAYA NO. 1000 RT 012 RW 003", "use": "home", "type": "both" }
    ],
    "managingOrganization": { "reference": "Organization/0901R001-1196708-1-ebbc9d66-ba73-404c-9f8f-655e2726638e", "display": "RSCM" }
  }
}
JSON,
                ],
                [
                    'id'      => 'fhir-encounter',
                    'code'    => '8.3.4',
                    'name'    => 'Encounter',
                    'ref_url' => 'https://www.hl7.org/fhir/Encounter.html',
                    'summary' => 'Riwayat episode kunjungan/rawat inap beserta SEP, rujukan masuk, diagnosis, dan periode rawat.',
                    'json'    => <<<'JSON'
{
  "resource": {
    "resourceType": "Encounter",
    "id": "0901R001-1196708-1-ef852407-45aa-43c7-b5e8-98d63b43c182",
    "identifier": [ { "system": "http://api.bpjs-kesehatan.go.id:8080/Vclaim-rest/SEP/", "value": "0901R0022818V028012" } ],
    "subject": { "reference": "Patient/0901R001-1196708-1-af272919-8ed1-4aa2-8808-ece97328007c", "display": "BASONI", "noSep": "0901R0012218V028012" },
    "class": { "system": "http://hl7.org/fhir/v3/ActCode", "code": "IMP", "display": "inpatient encounter" },
    "incomingReferral": [
      { "identifier": [ { "system": "nomor_rujukan_bpjs", "value": "..." }, { "system": "nomor_rujukan_internal_rs", "value": "..." } ] }
    ],
    "reason": [ { "coding": [ { "code": "", "display": null, "system": "http://hl7.org/fhir/sid/icd-10" } ], "text": "LUKA BAKAR 52% TBSA" } ],
    "diagnosis": [
      { "condition": { "reference": "Condition/0901R001-1196708-1-f5fd08a5-a274-4c9e-a2bd-b7dc57fda0e2", "role": { "coding": [ { "system": "http://hl7.org/fhir/diagnosis-role", "code": "DD", "display": "Discharge Diagnosis" } ] }, "rank": 1 } }
    ],
    "hospitalization": { "dischargeDisposition": [ { "coding": [ { "code": "home", "display": "Home", "system": "http://hl7.org/fhir/discharge-disposition" } ] } ] },
    "period": { "end": "2018-09-13 18:11:00", "start": "2018-08-15 04:21:36" },
    "status": "finished",
    "text": { "div": "Admitted to Instalasi Gawat Darurat, Cipto Mangunkusumo Hospital between 15 Agustus 2018 04:21 and 13 September 2018 18:11", "status": "generated" }
  }
}
JSON,
                ],
                [
                    'id'      => 'fhir-medication',
                    'code'    => '8.3.5',
                    'name'    => 'MedicationRequest',
                    'ref_url' => 'https://www.hl7.org/fhir/MedicationRequest.html',
                    'summary' => 'Daftar peresepan obat pasien beserta dosis, rute pemberian, dan dokter peminta.',
                    'json'    => <<<'JSON'
{
  "resource": [
    {
      "resourceType": "MedicationRequest",
      "text": { "div": "TETAGAM P SOLUTION, INJECTION 250 IU/1 ML" },
      "identifier": { "system": "id_resep_pulang", "value": "0901R001-1196708-1-e2e4c9b3-fc32-42d5-a693-32a370891560" },
      "subject": { "display": "BASONI", "reference": "Patient/0901R001-1196708-1-af272919-8ed1-4aa2-8808-ece97328007c" },
      "intent": "final",
      "medicationCodeableConcept": { "coding": [ { "code": "DRx0006657", "system": "http://rscm.co.id/drug" } ], "text": "TETAGAM P SOLUTION, INJECTION 250 IU/1 ML" },
      "dosageInstruction": [
        {
          "doseQuantity": { "code": "AMP", "system": "http://unitsofmeasure.org", "unit": "AMP", "value": "1" },
          "route": { "coding": [ { "code": "002", "display": "INTRAVENOUS", "system": "http://snomed.info/sct" } ] },
          "timing": { "repeat": { "frequency": "1", "period": 1, "periodUnit": "na" } },
          "additionalInstruction": [ { "text": "1 kali" } ]
        }
      ],
      "requester": {
        "agent": { "display": "Dimas, dr", "reference": "Practitioner/0901R001-1196708-1-5712547b-d49e-4a43-b20a-3f704f07ebc6" },
        "onBehalfOf": { "reference": "Organization/0901R001-1196708-1-d28a2a96-68af-4f94-a050-9d9c094b9066" }
      },
      "meta": { "lastUpdated": "2018-08-15 04:33:25" }
    },
    {
      "resourceType": "MedicationRequest",
      "text": { "div": "ZINC TAB DISPERSIBLE 20 MG" },
      "identifier": { "system": "id_resep_pulang", "value": "0901R001-1196708-1-afb5967c-576c-4042-b412-770b21336557" },
      "subject": { "display": "BASONI", "reference": "Patient/0901R001-1196708-1-af272919-8ed1-4aa2-8808-ece97328007c" },
      "intent": "final",
      "medicationCodeableConcept": { "coding": [ { "code": "DRx0017609", "system": "http://rscm.co.id/drug" } ], "text": "ZINC TAB DISPERSIBLE 20 MG" },
      "dosageInstruction": [
        {
          "doseQuantity": { "code": "TAB", "system": "http://unitsofmeasure.org", "unit": "TAB", "value": "2" },
          "route": { "coding": [ { "code": "001", "display": "ORAL", "system": "http://snomed.info/sct" } ] },
          "timing": { "repeat": { "frequency": "1", "period": 1, "periodUnit": "d" } },
          "additionalInstruction": [ { "text": "1 kali per hari" } ]
        }
      ],
      "requester": {
        "agent": { "display": "Lully Kurniawan, drg", "reference": "Practitioner/0901R001-1196708-1-8e4a4653-2565-4eab-9daa-2d9933a9d9ed" },
        "onBehalfOf": { "reference": "Organization/0901R001-1196708-1-0a803fcc-22bd-40c3-b017-f797c288e96f" }
      },
      "meta": { "lastUpdated": "2018-08-18 07:13:42" }
    }
  ]
}
JSON,
                ],
                [
                    'id'      => 'fhir-practitioner',
                    'code'    => '8.3.6',
                    'name'    => 'Practitioner',
                    'ref_url' => 'https://www.hl7.org/fhir/Practitioner.html',
                    'summary' => 'Identitas tenaga medis (SIP, NIK, nama lengkap, kontak, alamat).',
                    'json'    => <<<'JSON'
{
  "resource": {
    "resourceType": "Practitioner",
    "id": "0901R001-1196708-1-38b3196f-1adb-4336-af32-987290268ea7",
    "identifier": [
      { "use": "official", "system": "urn:oid:nomor_sip", "value": "1.2.01.3173.1834/14022/04.16.1" },
      { "use": "official", "type": { "coding": [ { "system": "http://hl7.org/fhir/v2/0203", "code": "NNIDN" } ] }, "value": "3172055103530001", "assigner": { "display": "KEMDAGRI" } }
    ],
    "name": [ { "use": "official", "text": "Suzanna Immanuel, Prof., Dr., dr., SpPK(K)" } ],
    "telecom": [
      { "system": "phone", "value": "0816-970-112", "use": "work" },
      { "system": "email", "value": "suzanna.immanuel@gmail.com", "use": "work" }
    ],
    "address": [ { "use": "home", "line": [ "Jl. Pasir Putih Vii/7 Rt.09/10 Ancol Kec.pademangan Jakut" ], "city": null, "postalCode": "64714", "country": null } ],
    "gender": "female",
    "birthDate": "1953-03-11 00:00:00"
  }
}
JSON,
                ],
                [
                    'id'      => 'fhir-organization',
                    'code'    => '8.3.7',
                    'name'    => 'Organization',
                    'ref_url' => 'https://www.hl7.org/fhir/Organization.html',
                    'summary' => 'Identitas fasilitas pelayanan kesehatan / unit instalasi (Kode BPJS & Kode Kemkes).',
                    'json'    => <<<'JSON'
{
  "resource": {
    "resourceType": "Organization",
    "id": "0901R001-1196708-1-672ca120-e0b4-449a-be3a-10a63c3c5519",
    "identifier": [
      { "use": "official", "system": "urn:oid:bpjs", "value": "0901R001" },
      { "use": "official", "system": "urn:oid:kemkes", "value": "3173014" }
    ],
    "type": [ { "coding": [ { "system": "http://hl7.org/fhir/organization-type", "code": "prov", "display": "Healthcare Provider" } ] } ],
    "name": "IGD - Radiologi",
    "alias": [ "RSCM" ],
    "telecom": [ { "system": "phone", "value": "1500-135", "use": "work" } ],
    "address": [
      { "use": "work", "text": "Jl. Pangeran Diponegoro No. 71, Kenari, Senen, RW.5, Jakarta Pusat, 10430, Indonesia", "city": "Jakarta Pusat", "state": "Daerah Khusus Ibukota Jakarta", "postalCode": "10430", "country": "IDN" }
    ]
  }
}
JSON,
                ],
                [
                    'id'      => 'fhir-condition',
                    'code'    => '8.3.8',
                    'name'    => 'Condition',
                    'ref_url' => 'https://www.hl7.org/fhir/Condition.html',
                    'summary' => 'Kondisi klinis / diagnosis pasien menggunakan kode ICD-10.',
                    'json'    => <<<'JSON'
{
  "resource": {
    "resourceType": "Condition",
    "id": "0901R001-1196708-1-f5fd08a5-a274-4c9e-a2bd-b7dc57fda0e2",
    "clinicalStatus": "active",
    "verificationStatus": "confirmed",
    "category": [ { "coding": [ { "system": "http://hl7.org/fhir/condition-category", "code": "encounter-diagnosis", "display": "Encounter Diagnosis" } ] } ],
    "code": {
      "coding": [ { "system": "http://hl7.org/fhir/sid/icd-10", "code": "T31.4", "display": "Burns involving 40-49% of body surface" } ],
      "text": "Burns involving 40-49% of body surface"
    },
    "subject": { "reference": "Patient/0901R001-1196708-1-af272919-8ed1-4aa2-8808-ece97328007c" },
    "onsetDateTime": "2018-08-16 07:47:07"
  }
}
JSON,
                ],
                [
                    'id'      => 'fhir-diagnosticreport',
                    'code'    => '8.3.9',
                    'name'    => 'DiagnosticReport',
                    'ref_url' => 'https://www.hl7.org/fhir/DiagnosticReport.html',
                    'summary' => 'Laporan hasil pemeriksaan penunjang (Radiologi, Laboratorium, Observation, kesimpulan).',
                    'json'    => <<<'JSON'
{
  "resource": [
    {
      "resourceType": "DiagnosticReport",
      "id": "0901R001-1229344-2-acd3b089-2989-4bce-a4e8-fff504997d97",
      "subject": { "reference": "Patient/0901R001-1229344-2-6ef979ae-49f9-40e2-a359-d01880075a01", "display": "WINO", "noSep": "0901R0017718V045116" },
      "category": { "coding": { "system": "http://hl7.org/fhir/v2/0074", "code": "RAD", "display": "Radiology" } },
      "status": "final",
      "performer": [ { "reference": "Organization/0901R001-1229344-2-58238900-03d7-474e-b507-4c9b72d64a09", "display": "Radiologi Dan Kedokteran Nuklir" } ],
      "result": [
        {
          "resourceType": "Observation",
          "id": "DX00150004994364",
          "status": "final",
          "text": { "status": "generated", "div": "Teknik: Radiografi toraks dalam proyeksi PA. Deskripsi: Jantung tidak membesar, cardiothoracic ratio < 50%..." },
          "issued": "2018-12-29 13:03:37",
          "effectiveDateTime": "2018-12-29 12:34:11",
          "code": { "coding": { "system": "http://snomed.info/sct", "code": "PROCx000025499", "display": "THORAX" }, "text": "THORAX" },
          "performer": { "reference": "Practitioner/0901R001-1229344-2-19ebfac8-4bc3-45f2-90ac-0acbf5c6d717", "display": "dr. Benny Zulkarnaien, SpRad (K)." },
          "conclusion": "Tak tampak kelainan radiologis pada jantung dan paru."
        }
      ]
    }
  ]
}
JSON,
                ],
                [
                    'id'      => 'fhir-procedure',
                    'code'    => '8.3.10',
                    'name'    => 'Procedure',
                    'ref_url' => 'https://www.hl7.org/fhir/Procedure.html',
                    'summary' => 'Tindakan / prosedur medis yang dilakukan (SNOMED-CT, pelaksana, bodySite, focalDevice).',
                    'json'    => <<<'JSON'
{
  "resource": [
    {
      "resourceType": "Procedure",
      "id": "0901R001-1193709-34-55c8999d-788b-43d8-bbd6-070ef25971ad",
      "text": { "status": "generated", "div": "Generated Narrative with Details" },
      "status": "completed",
      "code": { "coding": [ { "system": "http://snomed.info/sct", "code": "PROCx000032816", "display": "Triage" } ] },
      "subject": { "reference": "Patient/0901R001-1193709-34-af125c4b-cd0f-4877-b76a-532a3656da97", "display": "NURUL" },
      "context": { "reference": "Encounter/0901R001-1193709-34-8d887b38-feb9-4edf-b818-c49336448c90", "display": "NURUL encounter on 31 Desember 2018 17:08" },
      "performedPeriod": { "start": "2018-12-31 17:08:00", "end": "2018-12-31 17:08:00" },
      "performer": [
        { "role": { "coding": [ { "system": "http://snomed.info/sct", "code": "310512001", "display": "Medical oncologist" } ] }, "actor": { "reference": "Practitioner/0901R001-1193709-34-cbda45a0-305b-42c1-8a7c-ef6268ec8c0f", "display": "Septi Sari Yanti" } }
      ],
      "reasonCode": [ { "text": "DiagnosticReport/f201" } ],
      "bodySite": [ { "coding": [ { "system": "http://snomed.info/sct", "code": "272676008", "display": "Sphenoid bone" } ] } ],
      "focalDevice": [ { "action": { "coding": [ { "system": "http://hl7.org/fhir/device-action", "code": "implanted" } ] }, "manipulated": { "reference": "Device/example-pacemaker" } } ]
    }
  ]
}
JSON,
                ],
                [
                    'id'      => 'fhir-device',
                    'code'    => '8.3.11',
                    'name'    => 'Device',
                    'ref_url' => 'https://www.hl7.org/fhir/Device.html',
                    'summary' => 'Alat kesehatan / BMHP yang digunakan untuk pelayanan pasien.',
                    'json'    => <<<'JSON'
{
  "resource": [
    {
      "resourceType": "Device",
      "id": "0901R001-1180006-12-ddd99da0-3916-446e-8429-207c22738496",
      "identifier": [ { "system": "http://acme.com/devices/pacemakers/octane/serial", "value": "MDVx024590" } ],
      "type": { "coding": [ { "system": "http://acme.com/devices", "code": "MDVx024590", "display": "SKINTACT EASYTAB" } ] },
      "patient": { "reference": "Patient/0901R001-1180006-12-f37a5d7f-3d36-4897-952c-49dac09efc71" },
      "contact": [ { "system": "phone", "value": "ext 4352", "use": "work" } ]
    },
    {
      "resourceType": "Device",
      "id": "0901R001-1180006-12-a620a1d0-3926-4533-90b0-bc002f1d3b47",
      "identifier": [ { "system": "http://acme.com/devices/pacemakers/octane/serial", "value": "MDVx001160" } ],
      "type": { "coding": [ { "system": "http://acme.com/devices", "code": "MDVx001160", "display": "PEN NEEDLE 31 GA BD" } ] },
      "lotNumber": "ALKES",
      "manufacturer": "ANUGRAH ARGON MEDICA, PT",
      "patient": { "reference": "Patient/0901R001-1180006-12-f37a5d7f-3d36-4897-952c-49dac09efc71" },
      "contact": [ { "system": "phone", "value": "021 3861271", "use": "work" } ]
    }
  ]
}
JSON,
                ],
            ],
            'endpoints' => [],
        ],
        [
            'id'      => 'signature-fkrtl',
            'code'    => '8.4',
            'title'   => 'Create Signature FKRTL (i-Care)',
            'type'    => 'guide',
            'summary' => 'Autentikasi i-Care untuk FKRTL menggunakan 4 header wajib: X-cons-id, X-timestamp, X-signature (HMAC-SHA256), dan user_key.',
            'tables'  => [
                [
                    'title'   => 'Header HTTP Wajib FKRTL',
                    'columns' => ['#', 'Nama Header', 'Nilai (contoh)', 'Keterangan'],
                    'rows'    => [
                        ['1', 'X-cons-id', '743627386', 'Consumer ID dari BPJS Kesehatan'],
                        ['2', 'X-timestamp', '234234234', 'Generated unix-based timestamp'],
                        ['3', 'X-signature', 'DogC5UiQurNcigrBdQ3QN5oYvXeUF5E82I/LHUcI9v0=', 'Generated signature dengan pola HMAC-256'],
                        ['4', 'user_key', 'd795b04f4a72d74fae727be9da0xxxxx', 'user_key untuk akses webservice'],
                    ],
                ],
            ],
            'code_tabs' => $shared['signature_code_tabs'],
            'tool_cta'  => 'signature',
            'endpoints' => [],
        ],
        [
            'id'      => 'signature-fktp',
            'code'    => '8.5',
            'title'   => 'Create Signature FKTP (i-Care)',
            'type'    => 'guide',
            'summary' => 'Autentikasi i-Care untuk FKTP menambahkan header X-authorization (Base64 dari usernamePcare:passwordPcare:095).',
            'tables'  => [
                [
                    'title'   => 'Header HTTP Wajib FKTP',
                    'columns' => ['#', 'Nama Header', 'Nilai (contoh)', 'Keterangan'],
                    'rows'    => [
                        ['1', 'X-cons-id', '743627386', 'Consumer ID dari BPJS Kesehatan'],
                        ['2', 'X-timestamp', '234234234', 'Generated unix-based timestamp'],
                        ['3', 'X-signature', 'DogC5UiQurNcigrBdQ3QN5oYvXeUF5E82I/LHUcI9v0=', 'Generated signature dengan pola HMAC-256'],
                        ['4', 'X-authorization', 'MDkwMzA0MDI6UXdlcnR5MSE6MDk1', 'Base64(username:password:kdAplikasi)'],
                        ['5', 'user_key', 'd795b04f4a72d74fae727be9da0xxxxx', 'user_key untuk akses webservice'],
                    ],
                ],
            ],
            'blocks'  => [
                [
                    'kind'  => 'formula',
                    'title' => 'Perbedaan dengan FKRTL — Header X-authorization',
                    'body'  => "username      : usernamePcare\npassword      : passwordPcare\nkdAplikasi    : 095\nAuthorization : Base64(username:password:kdAplikasi)",
                ],
            ],
            'code_tabs' => $shared['signature_code_tabs'],
            'tool_cta'  => 'signature',
            'endpoints' => [],
        ],
        [
            'id'      => 'decrypt',
            'code'    => '8.6',
            'title'   => 'Decrypt (i-Care)',
            'type'    => 'guide',
            'summary' => 'Dekripsi AES-256-CBC (SHA-256) dan dekompresi LZ-String untuk response i-Care JKN (identik §3.2).',
            'blocks'  => [
                [
                    'kind'  => 'formula',
                    'title' => 'Langkah Dekripsi i-Care',
                    'body'  => "Key Enkripsi : consid + conspwd + timestamp request\n1. Dekripsi AES-256-CBC – SHA256\n2. Dekompresi LZ-String (decompressFromEncodedURIComponent)",
                ],
            ],
            'code_tabs' => $shared['decrypt_code_tabs'],
            'tool_cta'  => 'decrypt',
            'endpoints' => [],
        ],
        [
            'id'      => 'help',
            'code'    => '8.7',
            'title'   => 'Help — Kompresi GZip & Enkripsi AES (e-Rekam Medis)',
            'type'    => 'guide',
            'summary' => 'Panduan kompresi GZip dan enkripsi AES-256-CBC dengan key consid + secretkey + kodefaskes untuk payload dataMR e-Rekam Medis.',
            'tables'  => [
                [
                    'title'   => 'Header HTTP pada Halaman Help i-Care',
                    'columns' => ['#', 'Nama Header', 'Nilai (contoh)', 'Keterangan'],
                    'rows'    => [
                        ['1', 'X-cons-id', '743627386', 'Consumer ID dari BPJS Kesehatan'],
                        ['2', 'X-timestamp', '234234234', 'Generated unix-based timestamp'],
                        ['3', 'X-signature', 'DogC5UiQurNcigrBdQ3QN5oYvXeUF5E82I/LHUcI9v0=', 'Generated signature dengan pola HMAC-256'],
                    ],
                ],
            ],
            'blocks'  => [
                [
                    'kind'  => 'formula',
                    'title' => 'Key Enkripsi AES e-Rekam Medis (dataMR)',
                    'body'  => "Key Enkripsi = consid + secretkey + kodefaskes (concatenate string)\nAlgoritma    = AES-256-CBC dengan SHA-256(key) -> 32 byte Key, 16 byte pertama sebagai IV\nUrutan       = 1) Kompresi GZip JSON FHIR -> 2) Enkripsi AES-256-CBC -> Base64",
                ],
            ],
            'code_tabs' => [
                [
                    'lang'   => 'PHP (GZip + AES)',
                    'syntax' => 'php',
                    'code'   => <<<'CODE'
<?php
// 1. Kompresi GZip
$data = '{"resourceType":"Bundle","type":"document"}';
$compressed = gzcompress($data, 9);

// 2. Enkripsi AES-256-CBC
$encrypt_method = 'AES-256-CBC';
$encrypt_key = 'considsecretkeykodefaskes'; // gabungan consid + secretkey + kodefaskes

$key_hash = hex2bin(hash('sha256', $encrypt_key));
$iv = substr(hex2bin(hash('sha256', $encrypt_key)), 0, 16);

$encrypted_data = openssl_encrypt($compressed, $encrypt_method, $key_hash, 0, $iv);
echo "dataMR: " . $encrypted_data;
?>
CODE,
                ],
                [
                    'lang'   => 'Java (GZip)',
                    'syntax' => 'java',
                    'code'   => <<<'CODE'
import java.io.ByteArrayOutputStream;
import java.io.IOException;
import java.util.zip.GZIPOutputStream;

public class Main {
    public static String compress(String str) throws IOException {
        if (str == null || str.length() == 0) {
            return str;
        }
        ByteArrayOutputStream out = new ByteArrayOutputStream();
        GZIPOutputStream gzip = new GZIPOutputStream(out);
        gzip.write(str.getBytes());
        gzip.close();
        return out.toString("ISO-8859-1");
    }
}
CODE,
                ],
                [
                    'lang'   => 'Python (GZip + AES)',
                    'syntax' => 'python',
                    'code'   => <<<'CODE'
import gzip, hashlib, base64
from Crypto.Cipher import AES
from Crypto.Util.Padding import pad

# 1. Kompresi GZip
s_in = b'{"resourceType":"Bundle","type":"document"}'
s_out = gzip.compress(s_in)

# 2. Enkripsi AES-256-CBC
key = "considsecretkeykodefaskes"  # consid + secretkey + kodefaskes
key_hash = hashlib.sha256(key.encode('utf-8')).digest()
encryptor = AES.new(key_hash[0:32], AES.MODE_CBC, IV=key_hash[0:16])
ciphertext = encryptor.encrypt(pad(s_out, AES.block_size))
print(base64.b64encode(ciphertext).decode('utf-8'))
CODE,
                ],
                [
                    'lang'   => 'C# (GZip + AES)',
                    'syntax' => 'csharp',
                    'code'   => <<<'CODE'
string inputStr = "Hello world!";
byte[] inputBytes = Encoding.UTF8.GetBytes(inputStr);
using (var outputStream = new MemoryStream())
{
    using (var gZipStream = new GZipStream(outputStream, CompressionMode.Compress))
        gZipStream.Write(inputBytes, 0, inputBytes.Length);
    var outputBytes = outputStream.ToArray();
    var outputbase64 = Convert.ToBase64String(outputBytes);
    Console.WriteLine(outputbase64);
}

// AES Encrypt (key = consid + secretkey + kodefaskes)
public string Encrypt(string consid, string conspwd, string kodefaskes, string data)
{
    string key = consid + conspwd + kodefaskes;
    byte[][] keys = GetHashKeys(key);
    return EncryptStringToBytes_Aes(data, keys[0], keys[1]);
}
CODE,
                ],
                [
                    'lang'   => 'VB.Net (GZip)',
                    'syntax' => 'vbnet',
                    'code'   => <<<'CODE'
Public Function CompressGZip(input As String, Optional encoding As Encoding = Nothing) As Byte()
    encoding = If(encoding, Encoding.Unicode)
    Dim bytes As Byte() = encoding.GetBytes(input)
    Using stream As New MemoryStream()
        Using zipStream As New GZipStream(stream, CompressionMode.Compress)
            zipStream.Write(bytes, 0, bytes.Length)
            Return stream.ToArray()
        End Using
    End Using
End Function
CODE,
                ],
            ],
            'tool_cta'  => 'datamg',
            'endpoints' => [],
        ],
    ],
];
