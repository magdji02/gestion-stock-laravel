<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture {{ $facture->numero_facture }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        @media print {
            body { padding: 10px; }
            .no-print { display: none; }
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #007bff;
            padding-bottom: 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 20px;
            border-radius: 8px 8px 0 0;
        }
        
        .company-name {
            font-size: 28px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .company-tagline {
            font-size: 14px;
            color: #6c757d;
            font-style: italic;
            margin-bottom: 10px;
        }
        
        .company-info {
            font-size: 11px;
            color: #666;
        }
        
        .facture-title {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            margin: 25px 0;
            color: #007bff;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        
        .info-left, .info-right {
            display: table-cell;
            vertical-align: top;
            width: 50%;
            padding: 0 10px;
        }
        
        .info-box {
            border: 2px solid #007bff;
            padding: 15px;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,123,255,0.1);
        }
        
        .info-title {
            font-weight: bold;
            color: #007bff;
            margin-bottom: 12px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 5px;
        }
        
        .info-content {
            font-size: 12px;
            line-height: 1.6;
        }
        
        .table-container {
            margin: 25px 0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }
        
        th, td {
            padding: 12px 8px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        
        th {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            font-weight: bold;
            text-align: center;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .total-row {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-weight: bold;
            border-top: 2px solid #007bff;
        }
        
        .total-final {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            font-size: 14px;
            font-weight: bold;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 2px solid #dee2e6;
            padding-top: 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            padding: 20px;
            border-radius: 0 0 8px 8px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-brouillon { background: linear-gradient(135deg, #6c757d 0%, #495057 100%); }
        .status-envoyee { background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%); color: #000; }
        .status-payee { background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); }
        
        .amount {
            font-weight: bold;
            color: #007bff;
        }
        
        .summary-box {
            border: 2px solid #28a745;
            padding: 20px;
            background: linear-gradient(135deg, #d4edda 0%, #ffffff 100%);
            border-radius: 8px;
            margin-top: 25px;
        }
        
        .summary-title {
            font-weight: bold;
            color: #28a745;
            margin-bottom: 15px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .summary-total {
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
            text-align: center;
            margin-top: 10px;
            padding: 10px;
            background: white;
            border-radius: 5px;
            border: 1px solid #28a745;
        }
        
        .print-button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            margin: 10px 0;
        }
        
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 100px;
            color: rgba(0,123,255,0.05);
            z-index: -1;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="watermark">{{ $facture->numero_facture }}</div>
    
    <div class="container">
        <div class="header">
            <div class="company-name">GESTION STOCK</div>
            <div class="company-tagline">Solution Professionnelle de Gestion de Stock</div>
            <div class="company-info">
                📧 contact@gestionstock.sn | 📞 +221 XX XXX XXXX<br>
                📍 Dakar, Sénégal | 🌐 www.gestionstock.sn
            </div>
        </div>

        <button class="print-button no-print" onclick="window.print()">🖨️ Imprimer cette facture</button>

        <div class="facture-title">
            FACTURE N° {{ $facture->numero_facture }}
        </div>

        <div class="info-section">
            <div class="info-left">
                <div class="info-box">
                    <div class="info-title">📋 INFORMATIONS FACTURE</div>
                    <div class="info-content">
                        <strong>Numéro:</strong> {{ $facture->numero_facture }}<br>
                        <strong>Date d'émission:</strong> {{ $facture->date_facture->format('d/m/Y à H:i') }}<br>
                        <strong>Date d'impression:</strong> {{ now()->format('d/m/Y à H:i') }}<br>
                        <strong>Statut:</strong> 
                        <span class="status-badge status-{{ $facture->statut }}">
                            {{ ucfirst($facture->statut) }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="info-right">
                <div class="info-box">
                    <div class="info-title">👤 INFORMATIONS CLIENT</div>
                    <div class="info-content">
                        <strong>{{ $facture->client_nom }}</strong><br>
                        @if($facture->client_adresse)
                            📍 {{ $facture->client_adresse }}
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 40%">DÉSIGNATION</th>
                        <th style="width: 15%">QTÉ</th>
                        <th style="width: 20%">PRIX UNITAIRE</th>
                        <th style="width: 25%">TOTAL LIGNE</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($facture->items as $item)
                        <tr>
                            <td><strong>{{ $item->produit->designation }}</strong></td>
                            <td class="text-center">{{ $item->quantite }}</td>
                            <td class="text-right">{{ number_format($item->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                            <td class="text-right amount">{{ number_format($item->total_ligne, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="total-final">
                        <td colspan="3" class="text-center"><strong>💰 TOTAL GÉNÉRAL</strong></td>
                        <td class="text-right"><strong>{{ number_format($facture->total, 0, ',', ' ') }} FCFA</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="summary-box">
            <div class="summary-title">� RÉCAPITULATIF DE LA FACTURE</div>
            <div style="display: table; width: 100%;">
                <div style="display: table-cell; width: 50%; padding-right: 10px;">
                    <strong>📦 Nombre d'articles:</strong> {{ $facture->items->count() }}<br>
                    <strong>📊 Quantité totale:</strong> {{ $facture->items->sum('quantite') }} unités<br>
                    <strong>📅 Période:</strong> {{ $facture->date_facture->format('F Y') }}
                </div>
                <div style="display: table-cell; width: 50%; padding-left: 10px;">
                    <strong>💳 Mode de paiement:</strong> À définir<br>
                    <strong>⏰ Échéance:</strong> À définir<br>
                    <strong>🎯 TVA:</strong> Non applicable (Sénégal)
                </div>
            </div>
            <div class="summary-total">
                MONTANT TOTAL À PAYER: {{ number_format($facture->total, 0, ',', ' ') }} FCFA
            </div>
        </div>

        <div class="footer">
            <p><strong>🙏 Merci pour votre confiance !</strong></p>
            <p>Cette facture a été générée automatiquement par le système de gestion de stock</p>
            <p>📱 Pour toute question, contactez-nous via WhatsApp: <strong>+221 708 607 050</strong></p>
            <p style="margin-top: 10px; font-size: 9px; color: #999;">
                Document généré le {{ now()->format('d/m/Y à H:i:s') }} - Système de Gestion Stock v1.0
            </p>
        </div>
    </div>

    <script class="no-print">
        // Auto-print pour PDF
        if (window.location.href.includes('/pdf')) {
            setTimeout(function() {
                if (confirm('Voulez-vous télécharger cette facture en PDF ?')) {
                    window.print();
                }
            }, 1000);
        }
    </script>
</body>
</html>
