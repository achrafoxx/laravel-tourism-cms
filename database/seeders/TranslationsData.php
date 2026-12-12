<?php

namespace Database\Seeders;

class TranslationsData
{
    /**
     * Complete UI translation labels for all 6 active languages (en, fr, es, de, it, pt).
     *
     * @return array<int, array{0: string, 1: string, 2: array<string, string>}>
     */
    public static function uiTranslations(): array
    {
        return [
            ['nav', 'home', ['en' => 'Home', 'fr' => 'Accueil', 'es' => 'Inicio', 'de' => 'Startseite', 'it' => 'Home', 'pt' => 'Início']],
            ['nav', 'tours', ['en' => 'All Tours', 'fr' => 'Tous les Circuits', 'es' => 'Todos los Tours', 'de' => 'Alle Touren', 'it' => 'Tutti i Tour', 'pt' => 'Todos os Passeios']],
            ['nav', 'destinations', ['en' => 'Destinations', 'fr' => 'Destinations', 'es' => 'Destinos', 'de' => 'Reiseziele', 'it' => 'Destinazioni', 'pt' => 'Destinos']],
            ['nav', 'tailor_made', ['en' => 'Tailor-Made', 'fr' => 'Sur Mesure', 'es' => 'A Medida', 'de' => 'Maßgeschneidert', 'it' => 'Su Misura', 'pt' => 'Sob Medida']],
            ['nav', 'blog', ['en' => 'Travel Blog', 'fr' => 'Blog Voyage', 'es' => 'Blog de Viajes', 'de' => 'Reiseblog', 'it' => 'Blog di Viaggio', 'pt' => 'Blog de Viagens']],
            ['nav', 'about', ['en' => 'About Us', 'fr' => 'À Propos', 'es' => 'Sobre Nosotros', 'de' => 'Über Uns', 'it' => 'Chi Siamo', 'pt' => 'Sobre Nós']],
            ['nav', 'contact', ['en' => 'Contact', 'fr' => 'Contact', 'es' => 'Contacto', 'de' => 'Kontakt', 'it' => 'Contatti', 'pt' => 'Contato']],
            ['nav', 'plan_my_trip', ['en' => 'Plan My Trip', 'fr' => 'Planifier Mon Voyage', 'es' => 'Planificar Mi Viaje', 'de' => 'Reise Planen', 'it' => 'Pianifica il Viaggio', 'pt' => 'Planear Minha Viagem']],

            ['general', 'book_now', ['en' => 'Book Now', 'fr' => 'Réserver', 'es' => 'Reservar Ahora', 'de' => 'Jetzt Buchen', 'it' => 'Prenota Ora', 'pt' => 'Reservar Agora']],
            ['general', 'explore_tours', ['en' => 'Explore Tours', 'fr' => 'Découvrir les Circuits', 'es' => 'Explorar Tours', 'de' => 'Touren Entdecken', 'it' => 'Esplora i Tour', 'pt' => 'Explorar Passeios']],
            ['general', 'view_details', ['en' => 'View Details', 'fr' => 'Voir les Détails', 'es' => 'Ver Detalles', 'de' => 'Details Ansehen', 'it' => 'Vedi Dettagli', 'pt' => 'Ver Detalhes']],
            ['general', 'learn_more', ['en' => 'Learn More', 'fr' => 'En Savoir Plus', 'es' => 'Más Información', 'de' => 'Mehr Erfahren', 'it' => 'Scopri di Più', 'pt' => 'Saiba Mais']],
            ['general', 'from', ['en' => 'From', 'fr' => 'À partir de', 'es' => 'Desde', 'de' => 'Ab', 'it' => 'Da', 'pt' => 'A partir de']],
            ['general', 'per_person', ['en' => 'Per Person', 'fr' => 'Par Personne', 'es' => 'Por Persona', 'de' => 'Pro Person', 'it' => 'A Persona', 'pt' => 'Por Pessoa']],
            ['general', 'days', ['en' => 'Days', 'fr' => 'Jours', 'es' => 'Días', 'de' => 'Tage', 'it' => 'Giorni', 'pt' => 'Dias']],
            ['general', 'nights', ['en' => 'Nights', 'fr' => 'Nuits', 'es' => 'Noches', 'de' => 'Nächte', 'it' => 'Notti', 'pt' => 'Noites']],
            ['general', 'day', ['en' => 'Day', 'fr' => 'Jour', 'es' => 'Día', 'de' => 'Tag', 'it' => 'Giorno', 'pt' => 'Dia']],
            ['general', 'max_group', ['en' => 'Max Group', 'fr' => 'Groupe Max', 'es' => 'Grupo Máx.', 'de' => 'Max. Gruppe', 'it' => 'Gruppo Max', 'pt' => 'Grupo Máx.']],
            ['general', 'people', ['en' => 'People', 'fr' => 'Personnes', 'es' => 'Personas', 'de' => 'Personen', 'it' => 'Persone', 'pt' => 'Pessoas']],
            ['general', 'departure_from', ['en' => 'Departure from', 'fr' => 'Départ de', 'es' => 'Salida desde', 'de' => 'Abfahrt ab', 'it' => 'Partenza da', 'pt' => 'Partida de']],
            ['general', 'all_destinations', ['en' => 'All Destinations', 'fr' => 'Toutes les Destinations', 'es' => 'Todos los Destinos', 'de' => 'Alle Reiseziele', 'it' => 'Tutte le Destinazioni', 'pt' => 'Todos os Destinos']],
            ['general', 'all_categories', ['en' => 'All Categories', 'fr' => 'Toutes les Catégories', 'es' => 'Todas las Categorías', 'de' => 'Alle Kategorien', 'it' => 'Tutte le Categorie', 'pt' => 'Todas as Categorias']],
            ['general', 'filter_tours', ['en' => 'Filter Tours', 'fr' => 'Filtrer les Circuits', 'es' => 'Filtrar Tours', 'de' => 'Touren Filtern', 'it' => 'Filtra Tour', 'pt' => 'Filtrar Passeios']],
            ['general', 'search_placeholder', ['en' => 'Where do you want to go in Morocco?', 'fr' => 'Où souhaitez-vous aller au Maroc ?', 'es' => '¿A dónde quieres ir en Marruecos?', 'de' => 'Wohin möchten Sie in Marokko reisen?', 'it' => 'Dove vuoi andare in Marocco?', 'pt' => 'Onde deseja ir em Marrocos?']],
            ['general', 'search_button', ['en' => 'Search Tours', 'fr' => 'Rechercher', 'es' => 'Buscar Tours', 'de' => 'Touren Suchen', 'it' => 'Cerca Tour', 'pt' => 'Pesquisar Passeios']],
            ['general', 'no_tours_found', ['en' => 'No tours match your current filters. Try adjusting them or request a tailor-made itinerary.', 'fr' => 'Aucun circuit ne correspond à vos critères. Essayez d’ajuster les filtres ou demandez un voyage sur mesure.', 'es' => 'Ningún tour coincide con tus filtros. Ajusta tu búsqueda o solicita un itinerario a medida.', 'de' => 'Keine Touren entsprechen Ihren Filtern. Passen Sie die Suche an oder fragen Sie eine maßgeschneiderte Reise an.', 'it' => 'Nessun tour corrisponde ai tuoi filtri. Modifica la ricerca o richiedi un itinerario su misura.', 'pt' => 'Nenhum passeio corresponde aos seus filtros. Ajuste a busca ou solicite um roteiro sob medida.']],

            ['tour', 'overview', ['en' => 'Tour Overview', 'fr' => 'Aperçu du Circuit', 'es' => 'Resumen del Tour', 'de' => 'Tourübersicht', 'it' => 'Panoramica del Tour', 'pt' => 'Visão Geral do Passeio']],
            ['tour', 'highlights', ['en' => 'Tour Highlights', 'fr' => 'Points Forts', 'es' => 'Lo Más Destacado', 'de' => 'Höhepunkte', 'it' => 'Punti Salienti', 'pt' => 'Destaques do Passeio']],
            ['tour', 'itinerary', ['en' => 'Day-by-Day Itinerary', 'fr' => 'Itinéraire Jour par Jour', 'es' => 'Itinerario Día a Día', 'de' => 'Tagesverlauf', 'it' => 'Itinerario Giorno per Giorno', 'pt' => 'Itinerário Dia a Dia']],
            ['tour', 'included', ['en' => 'Included', 'fr' => 'Inclus', 'es' => 'Incluido', 'de' => 'Inklusive', 'it' => 'Incluso', 'pt' => 'Incluído']],
            ['tour', 'excluded', ['en' => 'Excluded', 'fr' => 'Non Inclus', 'es' => 'No Incluido', 'de' => 'Nicht Enthalten', 'it' => 'Escluso', 'pt' => 'Não Incluído']],
            ['tour', 'route_map_title', ['en' => 'Interactive Tour Route Map', 'fr' => 'Carte Interactive de l’Itinéraire', 'es' => 'Mapa Interactivo de la Ruta', 'de' => 'Interaktive Routenkarte', 'it' => 'Mappa Interattiva del Percorso', 'pt' => 'Mapa Interativo da Rota']],
            ['tour', 'replay_route', ['en' => 'Replay 4x4 Route', 'fr' => 'Rejouer le Trajet 4x4', 'es' => 'Repetir Ruta 4x4', 'de' => '4x4-Route Wiederholen', 'it' => 'Ripeti Percorso 4x4', 'pt' => 'Repetir Rota 4x4']],
            ['tour', 'pause_route', ['en' => 'Pause', 'fr' => 'Pause', 'es' => 'Pausa', 'de' => 'Pause', 'it' => 'Pausa', 'pt' => 'Pausar']],
            ['tour', 'play_route', ['en' => 'Play', 'fr' => 'Lire', 'es' => 'Reproducir', 'de' => 'Abspielen', 'it' => 'Avvia', 'pt' => 'Reproduzir']],
            ['tour', 'map_start', ['en' => 'START', 'fr' => 'DÉPART', 'es' => 'INICIO', 'de' => 'START', 'it' => 'PARTENZA', 'pt' => 'INÍCIO']],
            ['tour', 'map_end', ['en' => 'END', 'fr' => 'ARRIVÉE', 'es' => 'FIN', 'de' => 'ZIEL', 'it' => 'ARRIVO', 'pt' => 'FIM']],
            ['tour', 'faqs_title', ['en' => 'Frequently Asked Questions', 'fr' => 'Questions Fréquentes', 'es' => 'Preguntas Frecuentes', 'de' => 'Häufig Gestellte Fragen', 'it' => 'Domande Frequenti', 'pt' => 'Perguntas Frequentes']],
            ['tour', 'seasonal_guide_title', ['en' => 'Seasonal Guide & Weather Tip', 'fr' => 'Guide Saisonnier & Conseil Météo', 'es' => 'Guía Estacional y Clima', 'de' => 'Saisonaler Wetter-Tipp', 'it' => 'Guida Stagionale e Meteo', 'pt' => 'Guia Sazonal e Clima']],
            ['tour', 'best_time_to_visit', ['en' => 'Best Time to Visit', 'fr' => 'Meilleure Période', 'es' => 'Mejor Época para Visitar', 'de' => 'Beste Reisezeit', 'it' => 'Periodo Migliore', 'pt' => 'Melhor Época para Visitar']],
            ['tour', 'expected_temperature', ['en' => 'Expected Temperature', 'fr' => 'Température Moyenne', 'es' => 'Temperatura Esperada', 'de' => 'Erwartete Temperatur', 'it' => 'Temperatura Prevista', 'pt' => 'Temperatura Esperada']],
            ['tour', 'quick_packing_tip', ['en' => 'Quick Packing Tip', 'fr' => 'Conseil Valise', 'es' => 'Consejo de Equipaje', 'de' => 'Pack-Tipp', 'it' => 'Consiglio Valigia', 'pt' => 'Dica de Bagagem']],
            ['tour', 'download_pdf', ['en' => 'Download PDF Itinerary', 'fr' => 'Télécharger le Programme PDF', 'es' => 'Descargar Itinerario PDF', 'de' => 'PDF-Reiseplan Herunterladen', 'it' => 'Scarica Itinerario PDF', 'pt' => 'Baixar Roteiro em PDF']],
            ['tour', 'group_pricing', ['en' => 'Group Pricing Calculator', 'fr' => 'Calculateur Tarif Groupe', 'es' => 'Calculadora de Tarifas', 'de' => 'Gruppenpreis-Rechner', 'it' => 'Calcolatore Prezzi Gruppo', 'pt' => 'Calculadora de Preços']],
            ['tour', 'select_travelers', ['en' => 'Number of Travelers', 'fr' => 'Nombre de Voyageurs', 'es' => 'Número de Viajeros', 'de' => 'Anzahl der Reisenden', 'it' => 'Numero di Viaggiatori', 'pt' => 'Número de Viajantes']],
            ['tour', 'estimated_total', ['en' => 'Estimated Total', 'fr' => 'Total Estimé', 'es' => 'Total Estimado', 'de' => 'Geschätzter Gesamtpreis', 'it' => 'Totale Stimato', 'pt' => 'Total Estimado']],
            ['tour', 'overnight', ['en' => 'Overnight', 'fr' => 'Hébergement', 'es' => 'Alojamiento', 'de' => 'Übernachtung', 'it' => 'Pernottamento', 'pt' => 'Hospedagem']],
            ['tour', 'meals', ['en' => 'Meals', 'fr' => 'Repas', 'es' => 'Comidas', 'de' => 'Verpflegung', 'it' => 'Pasti', 'pt' => 'Refeições']],

            ['booking', 'booking_title', ['en' => 'Reserve or Inquire About This Tour', 'fr' => 'Réserver ou Demander un Devis', 'es' => 'Reservar o Solicitar Presupuesto', 'de' => 'Tour Buchen oder Anfragen', 'it' => 'Prenota o Richiedi Informazioni', 'pt' => 'Reservar ou Solicitar Orçamento']],
            ['booking', 'full_name', ['en' => 'Full Name', 'fr' => 'Nom Complet', 'es' => 'Nombre Completo', 'de' => 'Vollständiger Name', 'it' => 'Nome Completo', 'pt' => 'Nome Completo']],
            ['booking', 'email_address', ['en' => 'Email Address', 'fr' => 'Adresse Email', 'es' => 'Correo Electrónico', 'de' => 'E-Mail-Adresse', 'it' => 'Indirizzo Email', 'pt' => 'Endereço de Email']],
            ['booking', 'phone_whatsapp', ['en' => 'Phone / WhatsApp', 'fr' => 'Téléphone / WhatsApp', 'es' => 'Teléfono / WhatsApp', 'de' => 'Telefon / WhatsApp', 'it' => 'Telefono / WhatsApp', 'pt' => 'Telefone / WhatsApp']],
            ['booking', 'country', ['en' => 'Country', 'fr' => 'Pays', 'es' => 'País', 'de' => 'Land', 'it' => 'Paese', 'pt' => 'País']],
            ['booking', 'travel_date', ['en' => 'Preferred Travel Date', 'fr' => 'Date de Voyage Souhaitée', 'es' => 'Fecha de Viaje Preferida', 'de' => 'Gewünschtes Reisedatum', 'it' => 'Data di Viaggio Preferita', 'pt' => 'Data de Viagem Preferida']],
            ['booking', 'adults', ['en' => 'Adults', 'fr' => 'Adultes', 'es' => 'Adultos', 'de' => 'Erwachsene', 'it' => 'Adulti', 'pt' => 'Adultos']],
            ['booking', 'children', ['en' => 'Children', 'fr' => 'Enfants', 'es' => 'Niños', 'de' => 'Kinder', 'it' => 'Bambini', 'pt' => 'Crianças']],
            ['booking', 'special_requests', ['en' => 'Special Requests or Questions', 'fr' => 'Demandes Spéciales ou Questions', 'es' => 'Peticiones Especiales o Dudas', 'de' => 'Besondere Wünsche oder Fragen', 'it' => 'Richieste Speciali o Domande', 'pt' => 'Pedidos Especiais ou Dúvidas']],
            ['booking', 'send_inquiry', ['en' => 'Send Free Inquiry', 'fr' => 'Envoyer une Demande Gratuite', 'es' => 'Enviar Consulta Gratuita', 'de' => 'Kostenlose Anfrage Senden', 'it' => 'Invia Richiesta Gratuita', 'pt' => 'Enviar Consulta Gratuita']],
            ['booking', 'pay_online', ['en' => 'Book & Pay Online', 'fr' => 'Réserver & Payer en Ligne', 'es' => 'Reservar y Pagar Online', 'de' => 'Online Buchen & Bezahlen', 'it' => 'Prenota e Paga Online', 'pt' => 'Reservar e Pagar Online']],
            ['booking', 'whatsapp_book', ['en' => 'Book via WhatsApp', 'fr' => 'Réserver sur WhatsApp', 'es' => 'Reservar por WhatsApp', 'de' => 'Über WhatsApp Buchen', 'it' => 'Prenota su WhatsApp', 'pt' => 'Reservar pelo WhatsApp']],
            ['booking', 'inquiry_success', ['en' => 'Thank you! Your request has been received. Our travel specialist will respond within 2 hours.', 'fr' => 'Merci ! Votre demande a été reçue. Notre conseiller vous répondra sous 2 heures.', 'es' => '¡Gracias! Hemos recibido tu solicitud. Nuestro especialista responderá en menos de 2 horas.', 'de' => 'Vielen Dank! Ihre Anfrage ist eingegangen. Unser Reisespezialist antwortet innerhalb von 2 Stunden.', 'it' => 'Grazie! La tua richiesta è stata ricevuta. Il nostro consulente risponderà entro 2 ore.', 'pt' => 'Obrigado! Sua solicitação foi recebida. Nosso especialista responderá em até 2 horas.']],

            ['quiz', 'quiz_badge', ['en' => '30-Second Trip Finder', 'fr' => 'Trouvez Votre Voyage en 30s', 'es' => 'Buscador de Viaje en 30s', 'de' => '30-Sekunden-Reisefinder', 'it' => 'Trova Viaggio in 30s', 'pt' => 'Encontre Sua Viagem em 30s']],
            ['quiz', 'quiz_step_1', ['en' => 'How long would you like to travel?', 'fr' => 'Combien de jours souhaitez-vous voyager ?', 'es' => '¿Cuántos días te gustaría viajar?', 'de' => 'Wie lange möchten Sie reisen?', 'it' => 'Quanto tempo vorresti viaggiare?', 'pt' => 'Por quantos dias gostaria de viajar?']],
            ['quiz', 'quiz_step_2', ['en' => 'What is your preferred travel style?', 'fr' => 'Quel est votre style de voyage préféré ?', 'es' => '¿Cuál es tu estilo de viaje preferido?', 'de' => 'Welcher Reisestil passt zu Ihnen?', 'it' => 'Qual è il tuo stile di viaggio preferito?', 'pt' => 'Qual é o seu estilo de viagem preferido?']],
            ['quiz', 'quiz_step_3', ['en' => 'Who are you traveling with?', 'fr' => 'Avec qui voyagez-vous ?', 'es' => '¿Con quién viajas?', 'de' => 'Mit wem reisen Sie?', 'it' => 'Con chi viaggi?', 'pt' => 'Com quem você vai viajar?']],
            ['quiz', 'quiz_dur_1_3', ['en' => '1–3 Days (Short Escape)', 'fr' => '1–3 Jours (Escapade)', 'es' => '1–3 Días (Escapada Corta)', 'de' => '1–3 Tage (Kurztrip)', 'it' => '1–3 Giorni (Breve Fuga)', 'pt' => '1–3 Dias (Escapada Curta)']],
            ['quiz', 'quiz_dur_4_7', ['en' => '4–7 Days (Classic Circuit)', 'fr' => '4–7 Jours (Circuit Classique)', 'es' => '4–7 Días (Circuito Clásico)', 'de' => '4–7 Tage (Klassische Rundreise)', 'it' => '4–7 Giorni (Tour Classico)', 'pt' => '4–7 Dias (Circuito Clássico)']],
            ['quiz', 'quiz_dur_8_plus', ['en' => '8+ Days (Grand Morocco)', 'fr' => '8+ Jours (Grand Tour)', 'es' => '8+ Días (Gran Marruecos)', 'de' => '8+ Tage (Große Rundreise)', 'it' => '8+ Giorni (Gran Tour)', 'pt' => '8+ Dias (Grande Marrocos)']],
            ['quiz', 'quiz_style_desert', ['en' => 'Desert & Camels', 'fr' => 'Désert & Dromadaires', 'es' => 'Desierto y Camellos', 'de' => 'Wüste & Kamele', 'it' => 'Deserto e Cammelli', 'pt' => 'Deserto e Camelos']],
            ['quiz', 'quiz_style_imperial', ['en' => 'Imperial Cities & Culture', 'fr' => 'Villes Impériales & Culture', 'es' => 'Ciudades Imperiales y Cultura', 'de' => 'Königsstädte & Kultur', 'it' => 'Città Imperiali e Cultura', 'pt' => 'Cidades Imperiais e Cultura']],
            ['quiz', 'quiz_style_mountains', ['en' => 'Mountains & Nature', 'fr' => 'Montagnes & Nature', 'es' => 'Montañas y Naturaleza', 'de' => 'Berge & Natur', 'it' => 'Montagne e Natura', 'pt' => 'Montanhas e Natureza']],
            ['quiz', 'quiz_style_mix', ['en' => 'Mix of Everything', 'fr' => 'Un Mélange de Tout', 'es' => 'Mezcla de Todo', 'de' => 'Eine Mischung aus Allem', 'it' => 'Un Mix di Tutto', 'pt' => 'Mistura de Tudo']],
            ['quiz', 'quiz_group_couple', ['en' => 'Couple', 'fr' => 'En Couple', 'es' => 'En Pareja', 'de' => 'Als Paar', 'it' => 'In Coppia', 'pt' => 'Casal']],
            ['quiz', 'quiz_group_family', ['en' => 'Family with Kids', 'fr' => 'En Famille', 'es' => 'Familia con Niños', 'de' => 'Familie mit Kindern', 'it' => 'Famiglia con Bambini', 'pt' => 'Família com Crianças']],
            ['quiz', 'quiz_group_friends', ['en' => 'Friends', 'fr' => 'Entre Amis', 'es' => 'Con Amigos', 'de' => 'Mit Freunden', 'it' => 'Con Amici', 'pt' => 'Com Amigos']],
            ['quiz', 'quiz_group_solo', ['en' => 'Solo Traveler', 'fr' => 'Voyageur Solo', 'es' => 'Viajero Solo', 'de' => 'Alleinreisend', 'it' => 'Viaggiatore Singolo', 'pt' => 'Viajante Solo']],
            ['quiz', 'quiz_results_title', ['en' => 'Your Top Matching Morocco Tours', 'fr' => 'Vos Meilleurs Circuits Recommandés', 'es' => 'Tus Tours Ideales en Marruecos', 'de' => 'Ihre Passenden Marokko-Touren', 'it' => 'I Tuoi Tour Ideali in Marocco', 'pt' => 'Seus Passeios Recomendados']],
            ['quiz', 'quiz_restart', ['en' => 'Retake Quiz', 'fr' => 'Recommencer le Quiz', 'es' => 'Repetir Cuestionario', 'de' => 'Quiz Neu Starten', 'it' => 'Ripeti il Quiz', 'pt' => 'Refazer Quiz']],
            ['quiz', 'quiz_back', ['en' => 'Back', 'fr' => 'Retour', 'es' => 'Atrás', 'de' => 'Zurück', 'it' => 'Indietro', 'pt' => 'Voltar']],

            ['destination', 'destination_guide', ['en' => 'Morocco Destination Guide', 'fr' => 'Guide de Destination Maroc', 'es' => 'Guía de Destino en Marruecos', 'de' => 'Marokko-Reiseführer', 'it' => 'Guida alla Destinazione Marocco', 'pt' => 'Guia de Destino em Marrocos']],
            ['destination', 'tours_in_destination', ['en' => 'Tours Featuring This Destination', 'fr' => 'Circuits Incluant Cette Destination', 'es' => 'Tours que Visitan Este Destino', 'de' => 'Touren zu Diesem Reiseziel', 'it' => 'Tour con Questa Destinazione', 'pt' => 'Passeios Neste Destino']],
            ['destination', 'highlights_title', ['en' => 'Top Experiences & Highlights', 'fr' => 'Expériences & Incontournables', 'es' => 'Experiencias Imprescindibles', 'de' => 'Top-Erlebnisse & Highlights', 'it' => 'Esperienze Imperdibili', 'pt' => 'Melhores Experiências']],
            ['blog', 'read_article', ['en' => 'Read Article', 'fr' => 'Lire l’Article', 'es' => 'Leer Artículo', 'de' => 'Artikel Lesen', 'it' => 'Leggi Articolo', 'pt' => 'Ler Artigo']],
            ['blog', 'published_on', ['en' => 'Published on', 'fr' => 'Publié le', 'es' => 'Publicado el', 'de' => 'Veröffentlicht am', 'it' => 'Pubblicato il', 'pt' => 'Publicado em']],
            ['blog', 'by_author', ['en' => 'By', 'fr' => 'Par', 'es' => 'Por', 'de' => 'Von', 'it' => 'Di', 'pt' => 'Por']],
            ['footer', 'quick_links', ['en' => 'Quick Links', 'fr' => 'Liens Rapides', 'es' => 'Enlaces Rápidos', 'de' => 'Schnelllinks', 'it' => 'Link Rapidi', 'pt' => 'Links Rápidos']],
            ['footer', 'top_destinations', ['en' => 'Top Destinations', 'fr' => 'Meilleures Destinations', 'es' => 'Destinos Populares', 'de' => 'Top-Reiseziele', 'it' => 'Destinazioni Principali', 'pt' => 'Principais Destinos']],
            ['footer', 'contact_us', ['en' => 'Contact Us', 'fr' => 'Contactez-Nous', 'es' => 'Contáctanos', 'de' => 'Kontakt', 'it' => 'Contattaci', 'pt' => 'Fale Conosco']],
            ['footer', 'follow_us', ['en' => 'Follow Us', 'fr' => 'Suivez-Nous', 'es' => 'Síguenos', 'de' => 'Folge Uns', 'it' => 'Seguici', 'pt' => 'Siga-nos']],
        ];
    }

    /**
     * 5 clean header menu items across all 6 languages.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function menuItems(): array
    {
        return [
            ['route_name' => 'home', 'sort_order' => 1, 'labels' => ['en' => 'Home', 'fr' => 'Accueil', 'es' => 'Inicio', 'de' => 'Startseite', 'it' => 'Home', 'pt' => 'Início']],
            ['route_name' => 'tours.index', 'sort_order' => 2, 'labels' => ['en' => 'Tours', 'fr' => 'Circuits', 'es' => 'Tours', 'de' => 'Touren', 'it' => 'Tour', 'pt' => 'Passeios']],
            ['route_name' => 'pages.tailor_made', 'sort_order' => 3, 'labels' => ['en' => 'Tailor-Made', 'fr' => 'Sur Mesure', 'es' => 'A Medida', 'de' => 'Maßgeschneidert', 'it' => 'Su Misura', 'pt' => 'Sob Medida']],
            ['route_name' => 'pages.about', 'sort_order' => 4, 'labels' => ['en' => 'About Us', 'fr' => 'À Propos', 'es' => 'Sobre Nosotros', 'de' => 'Über Uns', 'it' => 'Chi Siamo', 'pt' => 'Sobre Nós']],
            ['route_name' => 'pages.contact', 'sort_order' => 5, 'labels' => ['en' => 'Contact Us', 'fr' => 'Contact', 'es' => 'Contacto', 'de' => 'Kontakt', 'it' => 'Contatti', 'pt' => 'Contato']],
        ];
    }

    /**
     * Translations for hero slides in es, de, it, pt (indexed 0..2).
     *
     * @return array<int, array<string, array<string, string>>>
     */
    public static function heroSlideExtraLocales(): array
    {
        return [
            0 => [
                'es' => ['title' => 'Vive la Magia del Sahara y el Marruecos Imperial', 'subtitle' => 'Tours privados en 4x4 de lujo, campamentos bajo las estrellas en Erg Chebbi y riads seleccionados por expertos locales.', 'cta_text' => 'Explorar Tours Privados', 'cta_url' => '/es/tours'],
                'de' => ['title' => 'Erleben Sie die Magie der Sahara & Königsstädte', 'subtitle' => 'Private Luxus-4x4-Touren, Sternennächte im Erg Chebbi Camp und handverlesene Riads von lokalen Marokko-Experten.', 'cta_text' => 'Private Touren Entdecken', 'cta_url' => '/de/tours'],
                'it' => ['title' => 'Vivi la Magia del Sahara e del Marocco Imperiale', 'subtitle' => 'Tour privati in 4x4 di lusso, campi tendati sotto le stelle a Erg Chebbi e riad selezionati da esperti locali.', 'cta_text' => 'Esplora i Tour Privati', 'cta_url' => '/it/tours'],
                'pt' => ['title' => 'Viva a Magia do Saara e do Marrocos Imperial', 'subtitle' => 'Passeios privados em 4x4 de luxo, acampamentos estrelados em Erg Chebbi e riads selecionados por especialistas locais.', 'cta_text' => 'Explorar Passeios Privados', 'cta_url' => '/pt/tours'],
            ],
            1 => [
                'es' => ['title' => 'De Marrakech a Fez Cruzando el Alto Atlas', 'subtitle' => 'Atraviesa antiguos puertos caravanas, visita Ait Benhaddou y duerme bajo un millón de estrellas en el desierto.', 'cta_text' => 'Diseñar Viaje a Medida', 'cta_url' => '/es/tailor-made'],
                'de' => ['title' => 'Von Marrakesch nach Fès über den Hohen Atlas', 'subtitle' => 'Überqueren Sie alte Karawanenpässe, besuchen Sie Aït Benhaddou und schlafen Sie unter Millionen Wüstensternen.', 'cta_text' => 'Wunschreise Planen', 'cta_url' => '/de/tailor-made'],
                'it' => ['title' => 'Da Marrakech a Fes Attraverso l’Alto Atlante', 'subtitle' => 'Attraversa antichi passi carovanieri, visita Aït Benhaddou e dormi sotto un milione di stelle nel deserto.', 'cta_text' => 'Crea il Tuo Viaggio su Misura', 'cta_url' => '/it/tailor-made'],
                'pt' => ['title' => 'De Marrakech a Fez pelo Alto Atlas', 'subtitle' => 'Atravesse antigas rotas de caravanas, visite Aït Benhaddou e durma sob um milhão de estrelas no deserto.', 'cta_text' => 'Planear Viagem sob Medida', 'cta_url' => '/pt/tailor-made'],
            ],
            2 => [
                'es' => ['title' => 'Chefchaouen la Perla Azul y Medinas Milenarias', 'subtitle' => 'Servicio privado puerta a puerta diseñado para viajeros de América y Europa.', 'cta_text' => 'Ver Destinos', 'cta_url' => '/es/destinations'],
                'de' => ['title' => 'Chefchaouen die Blaue Perle & Uralte Medinas', 'subtitle' => 'Nahtloser Tür-zu-Tür-Concierge-Service maßgeschneidert für Reisende aus Europa und Nordamerika.', 'cta_text' => 'Reiseziele Entdecken', 'cta_url' => '/de/destinations'],
                'it' => ['title' => 'Chefchaouen la Perla Blu e Medine Millenarie', 'subtitle' => 'Servizio privato porta a porta pensato su misura per i viaggiatori dall’Europa e dalle Americhe.', 'cta_text' => 'Scopri le Destinazioni', 'cta_url' => '/it/destinations'],
                'pt' => ['title' => 'Chefchaouen a Pérola Azul e Medinas Milenares', 'subtitle' => 'Atendimento privado porta a porta planeado especialmente para viajantes da Europa e das Américas.', 'cta_text' => 'Ver Destinos', 'cta_url' => '/pt/destinations'],
            ],
        ];
    }

    /**
     * Static & Archive page translations for es, de, it, pt keyed by page slug.
     *
     * @return array<string, array<string, array<string, string>>>
     */
    public static function pageExtraLocales(): array
    {
        return [
            'tours' => [
                'es' => ['banner_title' => 'Tours y Circuitos Privados por Marruecos', 'banner_subtitle' => 'Filtra por duración, ciudad de salida o estilo de viaje para encontrar tu expedición ideal.', 'content' => '<p>Cada itinerario es 100% privado y personalizable con chófer-guía en español, vehículos 4x4 climatizados y riads boutique con encanto.</p>'],
                'de' => ['banner_title' => 'Handverlesene Marokko-Touren & Rundreisen', 'banner_subtitle' => 'Filtern Sie nach Reisedauer, Abfahrtsort oder Reisestil für Ihre ideale Privatreise.', 'content' => '<p>Jede Route ist zu 100% privat und flexibel anpassbar – mit mehrsprachigen Fahrern, modernen klimatisierten 4x4-Fahrzeugen und ausgewählten Riads.</p>'],
                'it' => ['banner_title' => 'Tour Privati e Circuiti in Marocco', 'banner_subtitle' => 'Filtra per durata, città di partenza o stile di viaggio per trovare il tuo itinerario ideale.', 'content' => '<p>Ogni itinerario è privato al 100% e personalizzabile con autista-guida esperto, fuoristrada 4x4 climatizzato e riad di charme selezionati.</p>'],
                'pt' => ['banner_title' => 'Passeios e Circuitos Privados em Marrocos', 'banner_subtitle' => 'Filtre por duração, cidade de partida ou estilo de viagem para encontrar sua expedição ideal.', 'content' => '<p>Cada roteiro é 100% privado e personalizável com motorista-guia experiente, veículos 4x4 climatizados e riads cuidadosamente selecionados.</p>'],
            ],
            'destinations' => [
                'es' => ['banner_title' => 'Explora los Destinos Icónicos de Marruecos', 'banner_subtitle' => 'Desde las murallas rojas de Marrakech hasta las dunas doradas de Merzouga y las calles azules de Chefchaouen.', 'content' => '<p>Selecciona cualquier destino o punto de partida para descubrir circuitos privados, consejos estacionales y experiencias locales.</p>'],
                'de' => ['banner_title' => 'Entdecken Sie Marokkos Schönste Reiseziele', 'banner_subtitle' => 'Von den roten Stadtmauern Marrakeschs über die goldenen Dünen von Merzouga bis ins blaue Chefchaouen.', 'content' => '<p>Wählen Sie ein Reiseziel oder einen Abfahrtsort aus, um passende Privattouren und Insidertipps zu entdecken.</p>'],
                'it' => ['banner_title' => 'Esplora le Destinazioni Iconiche del Marocco', 'banner_subtitle' => 'Dalle mura rosse di Marrakech alle dune dorate di Merzouga e ai vicoli blu di Chefchaouen.', 'content' => '<p>Seleziona una destinazione o città di partenza per scoprire circuiti su misura e consigli di viaggio locali.</p>'],
                'pt' => ['banner_title' => 'Explore os Destinos Icónicos de Marrocos', 'banner_subtitle' => 'Das muralhas vermelhas de Marrakech às dunas douradas de Merzouga e às ruas azuis de Chefchaouen.', 'content' => '<p>Selecione qualquer destino ou cidade de partida para descobrir roteiros exclusivos e dicas sazonais.</p>'],
            ],
            'tailor-made' => [
                'es' => ['banner_title' => 'Diseña Tu Viaje a Medida por Marruecos', 'banner_subtitle' => 'Cuéntanos tus fechas, ritmo y deseos: nuestros especialistas en Marrakech prepararán tu propuesta en 24 horas.', 'content' => '<p>Ya sea una luna de miel en el Sahara, un viaje en familia por el Atlas o una ruta cultural por ciudades imperiales, adaptamos cada día a tu medida.</p>'],
                'de' => ['banner_title' => 'Gestalten Sie Ihre Maßgeschneiderte Marokko-Reise', 'banner_subtitle' => 'Nennen Sie uns Ihre Reisedaten und Wünsche – unsere Experten in Marrakesch erstellen Ihr Angebot binnen 24 Stunden.', 'content' => '<p>Ob Luxus-Flitterwochen in der Sahara, Familienabenteuer im Atlasgebirge oder Kulturreise durch die Königsstädte: Wir planen jedes Detail individuell.</p>'],
                'it' => ['banner_title' => 'Progetta il Tuo Viaggio su Misura in Marocco', 'banner_subtitle' => 'Condividi date e desideri: i nostri esperti a Marrakech prepareranno la tua proposta entro 24 ore.', 'content' => '<p>Che si tratti di una luna di miele nel Sahara, un’avventura in famiglia sull’Atlante o un tour culturale, cuciamo ogni tappa intorno a te.</p>'],
                'pt' => ['banner_title' => 'Crie a Sua Viagem Sob Medida em Marrocos', 'banner_subtitle' => 'Partilhe suas datas e preferências: nossos especialistas em Marrakech enviam uma proposta em até 24 horas.', 'content' => '<p>Seja uma lua de mel no Saara, viagem em família pelo Atlas ou roteiro cultural pelas cidades imperiais, personalizamos cada detalhe para você.</p>'],
            ],
            'about-us' => [
                'es' => [
                    'banner_title' => 'Sobre Atlas & Sahara Expeditions',
                    'banner_subtitle' => 'Operador boutique de viajes de lujo en Marrakech, elegido por viajeros de Estados Unidos, Canadá y Europa desde 2014.',
                    'content' => '<p>Nacidos en las estribaciones del Alto Atlas y educados en la hospitalidad tradicional del desierto, nuestro equipo fusiona el conocimiento íntimo de Marruecos con los más exigentes estándares internacionales de confort, privacidad y excelencia en el servicio.</p><p>Cada circuito que diseñamos es privado, pausado y creado a medida, permitiéndote conectar con las tradiciones vivas de artesanos centenarios, kasbahs fortificadas y noches bajo las estrellas del Sahara.</p>',
                    'sections_data' => [
                        'story_eyebrow' => 'NUESTRA HISTORIA Y FILOSOFÍA',
                        'story_title' => 'Arraigados en la Tradición Bereber, Creando Viajes Extraordinarios',
                        'story_badge' => 'Más de 10 Años Diseñando Expediciones Privadas de Lujo',
                        'founder_quote' => 'Marruecos no es solo un destino para contemplar; es un tapiz vivo de colores, aromas y hospitalidad ancestral para sentir en el alma.',
                        'founder_name' => 'Hamza y la Familia Fundadora de Atlas Expeditions',
                        'stats' => [
                            ['value' => '15+', 'label' => 'Años de Tradición Marroquí'],
                            ['value' => '12.000+', 'label' => 'Viajeros Satisfechos'],
                            ['value' => '100%', 'label' => 'Circuitos Privados a Medida'],
                            ['value' => '4.9 ★', 'label' => 'Valoración Media (800+ Reseñas)'],
                        ],
                        'values' => [
                            ['icon' => 'compass', 'title' => 'Conexión Local Auténtica', 'desc' => 'Chóferes-guías nativos bereberes que abren las puertas a aldeas de montaña, palacios privados y dunas secretas.'],
                            ['icon' => 'castle', 'title' => 'Riads de Lujo y Campamentos VIP', 'desc' => 'Alojamientos boutique seleccionados a mano en las medinas y jaimas de lujo con baño privado bajo el cielo sahariano.'],
                            ['icon' => 'car', 'title' => 'Flota Moderna de 4x4 Privados', 'desc' => 'Vehículos Toyota Land Cruiser y furgonetas Mercedes de alta gama con riguroso mantenimiento de seguridad.'],
                            ['icon' => 'heart', 'title' => 'Conserjería Dedicada 24/7', 'desc' => 'Atención personalizada en WhatsApp desde la primera consulta hasta tu vuelo de regreso a casa.'],
                            ['icon' => 'globe', 'title' => 'Compromiso Sostenible y Humano', 'desc' => 'Apoyo directo a cooperativas de mujeres de argán, maestros artesanos y familias nómadas.'],
                            ['icon' => 'shield', 'title' => 'Precios Transparentes y Flexibilidad', 'desc' => 'Tarifas directas sin costes ocultos y libertad total para personalizar el ritmo de cada día.'],
                        ],
                        'mission_eyebrow' => 'NUESTRA MISIÓN',
                        'mission_title' => 'Compartir la Magia Eterna de Marruecos con Dignidad y Elegancia',
                        'mission_text' => 'Creemos que viajar debe transformar. Cada itinerario es un encuentro humano genuino entre viajeros curiosos y nuestra querida tierra marroquí.',
                        'cta_title' => '¿Listo Para Diseñar Tu Expedición Exclusiva?',
                        'cta_subtitle' => 'Comparte tus ilusiones con nuestros especialistas en Marrakech y crearemos una propuesta a tu medida en 24 horas.',
                        'cta_btn_text' => 'Diseñar Mi Viaje a Medida',
                        'cta_btn_url' => '/tailor-made',
                    ],
                ],
                'de' => [
                    'banner_title' => 'Über Atlas & Sahara Expeditions',
                    'banner_subtitle' => 'Inhabergeführte Luxusreise-Manufaktur in Marrakesch, geschätzt von anspruchsvollen Gästen weltweit seit 2014.',
                    'content' => '<p>Im Hohen Atlas verwurzelt und mit der traditionellen Gastfreundschaft des Südens aufgewachsen, verbinden wir authentisches marokkanisches Insiderwissen mit westlichen Ansprüchen an Komfort, Sicherheit und persönlichen Service.</p><p>Jede unserer Reisen ist zu 100% privat und wird individuell für Sie kuratiert – von historischen Riads über stille Bergdörfer bis hin zu luxuriösen Wüstenzelten unter dem Sternenhimmel.</p>',
                    'sections_data' => [
                        'story_eyebrow' => 'UNSERE GESCHICHTE & PHILOSOPHIE',
                        'story_title' => 'Verwurzelt im Hohen Atlas, Schöpfer Unvergesslicher Marokko-Reisen',
                        'story_badge' => 'Über 10 Jahre Exzellenz in Maßgeschneiderten Privatreisen',
                        'founder_quote' => 'Marokko ist mehr als ein Reiseziel – es ist ein lebendiges Mosaik aus Farben, Gerüchen und herzlicher Gastfreundschaft, das man mit allen Sinnen erleben muss.',
                        'founder_name' => 'Hamza & das Gründerteam von Atlas Expeditions',
                        'stats' => [
                            ['value' => '15+', 'label' => 'Jahre Marokko-Erfahrung'],
                            ['value' => '12.000+', 'label' => 'Begeisterte Reisegäste'],
                            ['value' => '100%', 'label' => 'Private Rundreisen nach Maß'],
                            ['value' => '4.9 ★', 'label' => 'Bewertung (800+ Rezensionen)'],
                        ],
                        'values' => [
                            ['icon' => 'compass', 'title' => 'Authentische Lokale Begegnungen', 'desc' => 'Einheimische Berber-Fahrer und Guides öffnen Ihnen die Türen zu verborgenen Oasen und Kunsthandwerkern.'],
                            ['icon' => 'castle', 'title' => 'Handverlesene Riads & Luxus-Camps', 'desc' => 'Stilvolle Boutique-Riads in den Königsstädten und private Wüstencamps mit höchstem Komfort.'],
                            ['icon' => 'car', 'title' => 'Moderne Private 4x4-Flotte', 'desc' => 'Klimatisierte Toyota Land Cruiser und Mercedes-Vans nach höchsten Sicherheitsstandards gepflegt.'],
                            ['icon' => 'heart', 'title' => '24/7 Persönlicher Concierge-Service', 'desc' => 'Ihr persönlicher Reiseberater via WhatsApp von der ersten Planung bis zum Rückflug.'],
                            ['icon' => 'globe', 'title' => 'Nachhaltig & Gemeinschaftsorientiert', 'desc' => 'Direkte Unterstützung für Frauenkooperativen, Handwerker und Berberfamilien vor Ort.'],
                            ['icon' => 'shield', 'title' => 'Volle Preistransparenz & Flexibilität', 'desc' => 'Faire Direktpreise ohne Zwischenhändler und jederzeit anpassbare Tagesabläufe.'],
                        ],
                        'mission_eyebrow' => 'UNSER LEITBILD',
                        'mission_title' => 'Die Zeitlose Magie Marokkos mit Herz und Würde Vermitteln',
                        'mission_text' => 'Reisen soll berühren und verbinden. Jede Route verstehen wir als persönliche Brücke zwischen unseren Gästen und unserem Heimatland.',
                        'cta_title' => 'Bereit für Ihre Maßgeschneiderte Marokko-Expedition?',
                        'cta_subtitle' => 'Teilen Sie uns Ihre Wünsche mit – unsere Spezialisten in Marrakesch erstellen Ihr individuelles Angebot binnen 24 Stunden.',
                        'cta_btn_text' => 'Jetzt Wunschreise Gestalten',
                        'cta_btn_url' => '/tailor-made',
                    ],
                ],
                'it' => [
                    'banner_title' => 'Chi Siamo — Atlas & Sahara Expeditions',
                    'banner_subtitle' => 'Specialisti locali di viaggi di lusso su misura a Marrakech, scelti da viaggiatori di tutto il mondo dal 2014.',
                    'content' => '<p>Nati ai piedi dell’Alto Atlante e cresciuti secondo le nobili tradizioni dell’ospitalità berbera, uniamo una profonda conoscenza del territorio agli standard più elevati di comfort, puntualità ed eleganza.</p><p>I nostri itinerari sono interamente privati e modellati sulle tue passioni: dai riad segreti delle medine imperiali alle spettacolari notti sahariane illuminate da milioni di stelle.</p>',
                    'sections_data' => [
                        'story_eyebrow' => 'LA NOSTRA STORIA E FILOSOFIA',
                        'story_title' => 'Radici Autentiche nel Cuore del Marocco per Viaggi Fuori dal Comune',
                        'story_badge' => 'Oltre 10 Anni di Circuiti Privati d’Eccellenza in Marocco',
                        'founder_quote' => 'Il Marocco non è un semplice paese da visitare; è una sinfonia di colori, spezie e ospitalità antica che tocca le corde più intime del viaggiatore.',
                        'founder_name' => 'Hamza e la Famiglia Fondatrice di Atlas Expeditions',
                        'stats' => [
                            ['value' => '15+', 'label' => 'Anni di Passione Marocchina'],
                            ['value' => '12.000+', 'label' => 'Viaggiatori Accompagnati'],
                            ['value' => '100%', 'label' => 'Tour Privati e su Misura'],
                            ['value' => '4.9 ★', 'label' => 'Valutazione Media (800+ Recensioni)'],
                        ],
                        'values' => [
                            ['icon' => 'compass', 'title' => 'Autentica Connessione Locale', 'desc' => 'Autisti-guida berberi che ti accolgono in villaggi montani, antiche kasbah e oasi nascoste.'],
                            ['icon' => 'castle', 'title' => 'Riad di Charme e Bivacchi VIP', 'desc' => 'Dimore storiche nel cuore delle medine e magnifiche tende sahariane con bagno privato.'],
                            ['icon' => 'car', 'title' => 'Flotta Privata Moderna 4x4', 'desc' => 'Toyota Land Cruiser e minivan Mercedes costantemente controllati per la massima sicurezza.'],
                            ['icon' => 'heart', 'title' => 'Concierge Dedicato 24/7', 'desc' => 'Un referente personale su WhatsApp dal primo preventivo fino al rientro a casa.'],
                            ['icon' => 'globe', 'title' => 'Turismo Sostenibile e Solidale', 'desc' => 'Sostegno concreto a cooperative femminili di argan, artigiani locali e famiglie del deserto.'],
                            ['icon' => 'shield', 'title' => 'Prezzi Trasparenti e Flessibilità', 'desc' => 'Tariffe dirette senza intermediari e totale libertà nel gestire i ritmi di ogni giornata.'],
                        ],
                        'mission_eyebrow' => 'LA NOSTRA MISSIONE',
                        'mission_title' => 'Trasmettere la Magia Eterna del Marocco con Passione ed Eleganza',
                        'mission_text' => 'Crediamo che viaggiare debba arricchire l’anima. Ogni circuito è un dialogo autentico tra viaggiatori curiosi e la nostra amata terra.',
                        'cta_title' => 'Pronto a Creare il Tuo Viaggio su Misura in Marocco?',
                        'cta_subtitle' => 'Raccontaci i tuoi desideri: i nostri esperti a Marrakech prepareranno il tuo itinerario esclusivo in 24 ore.',
                        'cta_btn_text' => 'Progetta il Tuo Viaggio',
                        'cta_btn_url' => '/tailor-made',
                    ],
                ],
                'pt' => [
                    'banner_title' => 'Sobre a Atlas & Sahara Expeditions',
                    'banner_subtitle' => 'Operadora boutique de viagens de luxo em Marrakech, referência para viajantes do mundo inteiro desde 2014.',
                    'content' => '<p>Nascidos no sopé do Alto Atlas e criados na tradição da hospitalidade berbere, combinamos o conhecimento profundo do Marrocos com os mais rigorosos padrões ocidentais de conforto, segurança e atenção personalizada.</p><p>Cada roteiro que realizamos é 100% privado e desenhado sob medida para você, proporcionando vivências autênticas em riads boutique, aldeias tradicionais e acampamentos de luxo no deserto.</p>',
                    'sections_data' => [
                        'story_eyebrow' => 'NOSSA HISTÓRIA E FILOSOFIA',
                        'story_title' => 'Enraizados na Cultura Berbere, Desenhando Jornadas Extraordinárias',
                        'story_badge' => 'Mais de 10 Anos de Excelência em Expedições Privadas',
                        'founder_quote' => 'O Marrocos não é apenas um lugar no mapa; é um universo de sensações, cores vibrantes e sabedoria ancestral que se revela em cada sorriso.',
                        'founder_name' => 'Hamza e a Equipa Fundadora de Atlas Expeditions',
                        'stats' => [
                            ['value' => '15+', 'label' => 'Anos de Tradição Marroquina'],
                            ['value' => '12.000+', 'label' => 'Viajantes Encantados'],
                            ['value' => '100%', 'label' => 'Circuitos Privados Sob Medida'],
                            ['value' => '4.9 ★', 'label' => 'Classificação Média (800+ Avaliações)'],
                        ],
                        'values' => [
                            ['icon' => 'compass', 'title' => 'Ligação Local Autêntica', 'desc' => 'Motoristas-guias berberes nativos que abrem portas para aldeias remotas e dunas exclusivas.'],
                            ['icon' => 'castle', 'title' => 'Riads de Charme e Acampamentos VIP', 'desc' => 'Hospedagens selecionadas com carinho nas medinas e tendas de luxo com banheiro privado no Saara.'],
                            ['icon' => 'car', 'title' => 'Frota Privada 4x4 de Última Geração', 'desc' => 'Veículos Toyota Land Cruiser e vans Mercedes modernas mantidas com rigor absoluto.'],
                            ['icon' => 'heart', 'title' => 'Concierge Exclusivo 24/7', 'desc' => 'Apoio direto via WhatsApp do primeiro contato até o retorno seguro para casa.'],
                            ['icon' => 'globe', 'title' => 'Turismo Consciente e Solidário', 'desc' => 'Apoio a cooperativas de mulheres produtoras de argan, artesãos e famílias nómadas.'],
                            ['icon' => 'shield', 'title' => 'Preços Claros e Total Flexibilidade', 'desc' => 'Preços transparentes sem intermediários e liberdade para escolher o ritmo de cada dia.'],
                        ],
                        'mission_eyebrow' => 'NOSSA MISSÃO',
                        'mission_title' => 'Partilhar o Encanto Eterno de Marrocos com Rigor e Amor',
                        'mission_text' => 'Acreditamos que viajar transforma vidas. Cada viagem que criamos é uma partilha sincera entre você e o nosso amado Marrocos.',
                        'cta_title' => 'Pronto Para Criar Sua Viagem Exclusiva por Marrocos?',
                        'cta_subtitle' => 'Partilhe seus planos com os nossos especialistas em Marrakech e receba seu roteiro sob medida em 24 horas.',
                        'cta_btn_text' => 'Criar Minha Viagem Sob Medida',
                        'cta_btn_url' => '/tailor-made',
                    ],
                ],
            ],
            'contact-us' => [
                'es' => ['banner_title' => 'Contacta Con Nuestro Equipo en Marrakech', 'banner_subtitle' => '¿Tienes dudas sobre temporadas, vuelos o rutas privadas? Respondemos en menos de 2 horas.', 'content' => '<p>Escríbenos mediante el formulario, por correo electrónico o WhatsApp en cualquier momento. Atendemos los 7 días de la semana.</p>'],
                'de' => ['banner_title' => 'Kontaktieren Sie Unser Team in Marrakesch', 'banner_subtitle' => 'Fragen zu Reisezeiten, Flügen oder privaten Routen? Wir antworten innerhalb von 2 Stunden.', 'content' => '<p>Kontaktieren Sie uns jederzeit per Formular, E-Mail oder WhatsApp. Unser Team ist 7 Tage die Woche für Sie da.</p>'],
                'it' => ['banner_title' => 'Contatta il Nostro Team a Marrakech', 'banner_subtitle' => 'Domande su stagioni, voli o itinerari privati? Rispondiamo entro 2 ore.', 'content' => '<p>Scrivici tramite il modulo, via email o WhatsApp in qualsiasi momento. Siamo disponibili 7 giorni su 7.</p>'],
                'pt' => ['banner_title' => 'Contacte Nossa Equipa em Marrakech', 'banner_subtitle' => 'Dúvidas sobre melhor época, voos ou rotas privadas? Respondemos em até 2 horas.', 'content' => '<p>Entre em contato pelo formulário, email ou WhatsApp a qualquer momento. Atendimento 7 dias por semana.</p>'],
            ],
            'blog' => [
                'es' => ['banner_title' => 'Diario de Viaje y Guías de Marruecos', 'banner_subtitle' => 'Listas de equipaje, clima por temporada, cultura local y consejos de nuestros guías.', 'content' => '<p>Guías prácticas escritas para ayudarte a preparar el viaje de tus sueños a Marruecos.</p>'],
                'de' => ['banner_title' => 'Marokko-Reisejournal & Insider-Tipps', 'banner_subtitle' => 'Packlisten, saisonale Wetterinfos, Kultur-Knigge und Geheimtipps unserer lokalen Guides.', 'content' => '<p>Praktische Reisetipps von unseren Marokko-Spezialisten für Ihre optimale Vorbereitung.</p>'],
                'it' => ['banner_title' => 'Diario di Viaggio e Guide del Marocco', 'banner_subtitle' => 'Cosa mettere in valigia, clima stagionale, tradizioni e consigli dei nostri esperti locali.', 'content' => '<p>Consigli pratici scritti per preparare al meglio il tuo viaggio in Marocco.</p>'],
                'pt' => ['banner_title' => 'Diário de Viagem e Guias de Marrocos', 'banner_subtitle' => 'Dicas de bagagem, clima por estação, etiqueta cultural e segredos dos nossos guias locais.', 'content' => '<p>Conselhos práticos preparados pelos nossos especialistas para a sua viagem a Marrocos.</p>'],
            ],
            'terms-of-use' => [
                'es' => [
                    'banner_title' => 'Términos de Uso y Condiciones de Reserva',
                    'banner_subtitle' => 'Políticas de reserva transparentes, condiciones de pago y cancelación para tu viaje privado por Marruecos.',
                    'content' => '<h2>1. Aceptación de los Términos</h2><p>Al acceder a nuestro sitio web o reservar un tour con Morocco Tours, aceptas cumplir los presentes Términos y Condiciones Generales.</p><h2>2. Confirmación de Reserva</h2><p>Tu reserva se considerará formalizada una vez emitido el bono de confirmación oficial con número de referencia.</p><h2>3. Pagos y Divisas</h2><p>Todos los precios se gestionan de forma transparente con pasarelas de pago cifradas SSL de 256 bits (Stripe y PayPal).</p><h2>4. Política de Cancelación</h2><ul><li><strong>Más de 30 días antes del inicio:</strong> Reembolso del 100%.</li><li><strong>De 15 a 30 días:</strong> Reembolso del 50%.</li><li><strong>Menos de 15 días:</strong> No reembolsable debido a compromisos con transportistas y alojamientos.</li></ul><h2>5. Seguro de Viaje</h2><p>Recomendamos a todos los pasajeros disponer de un seguro de asistencia médica y de viaje internacional.</p>',
                ],
                'de' => [
                    'banner_title' => 'Nutzungsbedingungen & Buchungsrichtlinien',
                    'banner_subtitle' => 'Klare und transparente Buchungs- und Stornobedingungen für Ihre maßgeschneiderte Marokko-Reise.',
                    'content' => '<h2>1. Geltungsbereich</h2><p>Mit der Nutzung unserer Webseite und der Buchung von Privattouren erklären Sie sich mit den nachstehenden Bedingungen einverstanden.</p><h2>2. Buchung & Bestätigung</h2><p>Eine Reservierung wird verbindlich, sobald wir Ihnen eine schriftliche Reisebestätigung mit Vorgangsnummer ausstellen.</p><h2>3. Zahlungsabwicklung</h2><p>Zahlungen erfolgen über zertifizierte SSL-verschlüsselte Gateways wie Stripe und PayPal.</p><h2>4. Stornierungsbedingungen</h2><ul><li><strong>Bis 30 Tage vor Abreise:</strong> 100% Rückerstattung.</li><li><strong>15 bis 30 Tage vor Abreise:</strong> 50% Erstattung.</li><li><strong>Weniger als 15 Tage:</strong> Keine Erstattung möglich.</li></ul><h2>5. Reiseversicherung</h2><p>Wir empfehlen den Abschluss einer umfassenden Reisekranken- und Reiserücktrittsversicherung.</p>',
                ],
                'it' => [
                    'banner_title' => 'Termini d\'Uso e Condizioni di Prenotazione',
                    'banner_subtitle' => 'Condizioni chiare e trasparenti per la prenotazione e la cancellazione del tuo viaggio privato in Marocco.',
                    'content' => '<h2>1. Accettazione dei Termini</h2><p>Accedendo a questo sito e prenotando i nostri servizi di viaggio, accetti integralmente i presenti termini e condizioni.</p><h2>2. Conferma del Tour</h2><p>La prenotazione è confermata all\'emissione del voucher ufficiale con codice di riferimento.</p><h2>3. Pagamenti Sicuri</h2><p>I pagamenti con carta di credito sono elaborati tramite connessione protetta SSL a 256 bit (Stripe / PayPal).</p><h2>4. Politica di Cancellazione</h2><ul><li><strong>Oltre 30 giorni prima della partenza:</strong> Rimborso del 100%.</li><li><strong>Tra 15 e 30 giorni:</strong> Rimborso del 50%.</li><li><strong>Meno di 15 giorni:</strong> Nessun rimborso.</li></ul><h2>5. Assicurazione di Viaggio</h2><p>È vivamente consigliata la stipula di un\'assicurazione sanitaria e di viaggio internazionale.</p>',
                ],
                'pt' => [
                    'banner_title' => 'Termos de Uso e Condições de Reserva',
                    'banner_subtitle' => 'Políticas claras de reserva, pagamento e cancelamento para a sua viagem privada por Marrocos.',
                    'content' => '<h2>1. Termos Gerais</h2><p>Ao utilizar o nosso website e reservar roteiros com a Morocco Tours, concorda com as presentes condições de serviço.</p><h2>2. Confirmação de Reserva</h2><p>A sua viagem é confirmada após emissão do comprovativo oficial de reserva com número de referência.</p><h2>3. Pagamentos e Segurança</h2><p>Os pagamentos são processados com segurança através de gateways com certificação SSL de 256 bits.</p><h2>4. Política de Cancelamento</h2><ul><li><strong>Mais de 30 dias antes do início:</strong> Reembolso de 100%.</li><li><strong>15 a 30 dias:</strong> Reembolso de 50%.</li><li><strong>Menos de 15 dias:</strong> Sem reembolso.</li></ul><h2>5. Seguro de Viagem</h2><p>Recomendamos a contratação de seguro de viagem internacional com assistência médica completa.</p>',
                ],
            ],
            'privacy-policy' => [
                'es' => [
                    'banner_title' => 'Política de Privacidad',
                    'banner_subtitle' => 'Cómo protegemos tus datos personales conforme al RGPD y los más altos estándares internacionales.',
                    'content' => '<h2>1. Datos que Recopilamos</h2><p>Recopilamos únicamente los datos necesarios para gestionar presupuestos y reservas de tours (nombre, email, teléfono, país y preferencias). No almacenamos números de tarjeta de crédito en nuestros servidores.</p><h2>2. Finalidad del Tratamiento</h2><p>Los datos se utilizan exclusivamente para coordinar tu viaje y brindarte atención durante tu estancia en Marruecos.</p><h2>3. Derechos del Usuario</h2><p>Tienes derecho a acceder, corregir o solicitar la eliminación total de tus datos personales en cualquier momento.</p>',
                ],
                'de' => [
                    'banner_title' => 'Datenschutzerklärung',
                    'banner_subtitle' => 'Wie Morocco Tours Ihre persönlichen Daten gemäß DSGVO und internationalen Sicherheitsstandards schützt.',
                    'content' => '<h2>1. Datenerfassung</h2><p>Wir erheben nur Daten, die für Reiseanfragen und Buchungen erforderlich sind (Name, E-Mail, Telefonnummer, Reisedaten). Zahlungsdaten werden ausschließlich über zertifizierte Zahlungsdienstleister (Stripe / PayPal) verarbeitet.</p><h2>2. Datennutzung</h2><p>Ihre Daten dienen ausschließlich der Organisation Ihrer Privatreise in Marokko und der Gästebetreuung.</p><h2>3. Ihre Rechte (DSGVO)</h2><p>Sie haben jederzeit das Recht auf Auskunft, Berichtigung und Löschung Ihrer gespeicherten personenbezogenen Daten.</p>',
                ],
                'it' => [
                    'banner_title' => 'Informativa sulla Privacy',
                    'banner_subtitle' => 'Come proteggiamo i tuoi dati personali in conformità al GDPR e agli standard internazionali di riservatezza.',
                    'content' => '<h2>1. Dati Raccolti</h2><p>Raccogliamo unicamente i dati necessari per organizzare i tour richiesti (nome, email, numero di telefono, date del viaggio). Nessun dato bancario viene memorizzato sui nostri server.</p><h2>2. Utilizzo delle Informazioni</h2><p>Le informazioni sono utilizzate esclusivamente per la gestione delle prenotazioni e l\'assistenza durante il viaggio in Marocco.</p><h2>3. I Tuoi Diritti</h2><p>In base al GDPR, puoi richiedere in qualunque momento la modifica o la cancellazione dei tuoi dati personali.</p>',
                ],
                'pt' => [
                    'banner_title' => 'Política de Privacidade',
                    'banner_subtitle' => 'Como a Morocco Tours protege os seus dados pessoais em conformidade com o RGPD e normas internacionais.',
                    'content' => '<h2>1. Dados Recolhidos</h2><p>Recolhemos apenas as informações necessárias para a organização da sua viagem (nome, email, telefone, preferências). Não guardamos dados de cartões de crédito em servidores próprios.</p><h2>2. Utilização dos Dados</h2><p>As informações são utilizadas estritamente para coordenar serviços de transporte, riads e passeios em Marrocos.</p><h2>3. Seus Direitos</h2><p>Pode solicitar a qualquer momento a consulta, alteração ou eliminação dos seus dados pessoais.</p>',
                ],
            ],
        ];
    }

    /**
     * Homepage section translations for es, de, it, pt keyed by section_key.
     *
     * @return array<string, array<string, array<string, string>>>
     */
    public static function homepageSectionExtraLocales(): array
    {
        return [
            'hero_slider' => [
                'es' => ['title' => 'Carrusel Principal', 'subtitle' => '', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
                'de' => ['title' => 'Hero-Slider', 'subtitle' => '', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
                'it' => ['title' => 'Slider Principale', 'subtitle' => '', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
                'pt' => ['title' => 'Slider Principal', 'subtitle' => '', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
            ],
            'quick_search' => [
                'es' => ['title' => 'Encuentra Tu Aventura en Marruecos', 'subtitle' => 'Busca tours privados por destino, duración o estilo', 'content' => '', 'cta_text' => 'Buscar Tours', 'cta_url' => '/es/tours'],
                'de' => ['title' => 'Finden Sie Ihr Marokko-Abenteuer', 'subtitle' => 'Privattouren nach Reiseziel, Dauer oder Reisestil filtern', 'content' => '', 'cta_text' => 'Touren Suchen', 'cta_url' => '/de/tours'],
                'it' => ['title' => 'Trova la Tua Avventura in Marocco', 'subtitle' => 'Cerca tour privati per destinazione, durata o stile', 'content' => '', 'cta_text' => 'Cerca Tour', 'cta_url' => '/it/tours'],
                'pt' => ['title' => 'Encontre Sua Aventura em Marrocos', 'subtitle' => 'Pesquise passeios privados por destino, duração ou estilo', 'content' => '', 'cta_text' => 'Pesquisar Passeios', 'cta_url' => '/pt/tours'],
            ],
            'trip_finder_quiz' => [
                'es' => ['title' => '¿No Sabes Por Dónde Empezar? Haz Nuestro Quiz de 30 Segundos', 'subtitle' => 'Responde 3 preguntas rápidas y descubre tus rutas ideales por Marruecos.', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
                'de' => ['title' => 'Noch Unentschlossen? Unser 30-Sekunden-Reisefinder', 'subtitle' => 'Beantworten Sie 3 kurze Fragen für Ihre idealen Marokko-Routen.', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
                'it' => ['title' => 'Indeciso su Dove Iniziare? Fai il Quiz di 30 Secondi', 'subtitle' => 'Rispondi a 3 brevi domande e scopri gli itinerari più adatti a te.', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
                'pt' => ['title' => 'Não Sabe Por Onde Começar? Faça Nosso Quiz de 30 Segundos', 'subtitle' => 'Responda 3 perguntas rápidas e receba os roteiros ideais para o seu perfil.', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
            ],
            'featured_destinations' => [
                'es' => ['title' => 'Destinos Icónicos y Puntos de Salida', 'subtitle' => 'Inicia tu expedición privada desde Marrakech, Fez, Casablanca o Tánger.', 'content' => '', 'cta_text' => 'Ver Todos los Destinos', 'cta_url' => '/es/destinations'],
                'de' => ['title' => 'Ikonische Reiseziele & Startstädte', 'subtitle' => 'Starten Sie Ihre private Rundreise ab Marrakesch, Fès, Casablanca oder Tanger.', 'content' => '', 'cta_text' => 'Alle Reiseziele', 'cta_url' => '/de/destinations'],
                'it' => ['title' => 'Destinazioni Iconiche e Città di Partenza', 'subtitle' => 'Inizia la tua spedizione privata da Marrakech, Fes, Casablanca o Tangeri.', 'content' => '', 'cta_text' => 'Tutte le Destinazioni', 'cta_url' => '/it/destinations'],
                'pt' => ['title' => 'Destinos Icónicos e Pontos de Partida', 'subtitle' => 'Comece a sua expedição privada em Marrakech, Fez, Casablanca ou Tânger.', 'content' => '', 'cta_text' => 'Todos os Destinos', 'cta_url' => '/pt/destinations'],
            ],
            'featured_categories' => [
                'es' => ['title' => 'Explora por Estilo de Experiencia', 'subtitle' => 'Desde escapadas de 1 día hasta grandes recorridos de 14 días por Marruecos.', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
                'de' => ['title' => 'Nach Reiseerlebnis Entdecken', 'subtitle' => 'Von Tagesausflügen bis hin zu großen 14-Tage-Marokko-Rundreisen.', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
                'it' => ['title' => 'Esplora per Stile di Viaggio', 'subtitle' => 'Da escursioni giornaliere fino a grandi tour di 14 giorni in Marocco.', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
                'pt' => ['title' => 'Explore por Tipo de Experiência', 'subtitle' => 'De passeios de 1 dia a grandes circuitos de 14 dias por todo Marrocos.', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
            ],
            'popular_tours' => [
                'es' => ['title' => 'Tours Privados Más Populares en Marruecos', 'subtitle' => 'Itinerarios favoritos entre viajeros de Europa y América.', 'content' => '', 'cta_text' => 'Explorar Todos los Tours', 'cta_url' => '/es/tours'],
                'de' => ['title' => 'Beliebteste Private Marokko-Touren', 'subtitle' => 'Handverlesene Routen, die von Gästen weltweit geschätzt werden.', 'content' => '', 'cta_text' => 'Alle Touren Ansehen', 'cta_url' => '/de/tours'],
                'it' => ['title' => 'Tour Privati Più Popolari in Marocco', 'subtitle' => 'Itinerari selezionati amati dai viaggiatori internazionali.', 'content' => '', 'cta_text' => 'Vedi Tutti i Tour', 'cta_url' => '/it/tours'],
                'pt' => ['title' => 'Passeios Privados Mais Populares em Marrocos', 'subtitle' => 'Roteiros escolhidos a dedo e adorados por viajantes internacionais.', 'content' => '', 'cta_text' => 'Ver Todos os Passeios', 'cta_url' => '/pt/tours'],
            ],
            'why_choose_us' => [
                'es' => ['title' => '¿Por Qué Reservar Con Especialistas Locales?', 'subtitle' => 'Tarifas directas de agencia, asistencia 24/7 e inmersión cultural auténtica.', 'content' => 'Vehículos 4x4 climatizados y vans privadas|Guías-chófer oficiales multilingües|Riads boutique y campamentos privados en el Sahara|Cancelación flexible sin comisiones de intermediarios', 'cta_text' => 'Conoce Nuestra Agencia', 'cta_url' => '/es/about-us'],
                'de' => ['title' => 'Warum Bei Lokalen Marokko-Spezialisten Buchen?', 'subtitle' => 'Direktpreise ohne Zwischenhändler, 24/7-Concierge und echte Kultur.', 'content' => '100% private klimatisierte 4x4 & Luxus-Vans|Lizenzierte mehrsprachige Fahrer-Guides|Handverlesene Riads & Ensuite-Wüstencamps|Flexible kostenlose Stornierung ohne Aufpreis', 'cta_text' => 'Über Unsere Agentur', 'cta_url' => '/de/about-us'],
                'it' => ['title' => 'Perché Prenotare Con Specialisti Locali?', 'subtitle' => 'Tariffe dirette d’agenzia, assistenza 24/7 e autentica immersione culturale.', 'content' => 'Veicoli 4x4 climatizzati e van privati di lusso|Autisti-guide autorizzati multilingue|Riad selezionati e campi privati con bagno nel deserto|Cancellazione flessibile senza costi nascosti', 'cta_text' => 'Scopri l’Agenzia', 'cta_url' => '/it/about-us'],
                'pt' => ['title' => 'Por Que Reservar Com Especialistas Locais?', 'subtitle' => 'Tarifas diretas da operadora, suporte 24/7 e imersão cultural autêntica.', 'content' => '4x4 climatizados e vans privadas de luxo|Motoristas-guias credenciados multilingues|Riads charmosos e acampamentos privativos no Saara|Cancelamento flexível sem taxas de intermediários', 'cta_text' => 'Sobre a Operadora', 'cta_url' => '/pt/about-us'],
            ],
            'verified_reviews' => [
                'es' => ['title' => 'Opiniones Verificadas de Nuestros Viajeros', 'subtitle' => 'Valoración de 4.9/5 en TripAdvisor y Google.', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
                'de' => ['title' => 'Verifizierte Bewertungen Unserer Gäste', 'subtitle' => 'Mit 4,9/5 Sternen auf TripAdvisor und Google bewertet.', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
                'it' => ['title' => 'Recensioni Verificate dei Nostri Viaggiatori', 'subtitle' => 'Valutazione 4.9/5 su TripAdvisor e Google.', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
                'pt' => ['title' => 'Avaliações Verificadas dos Nossos Viajantes', 'subtitle' => 'Nota 4.9/5 no TripAdvisor e Google.', 'content' => '', 'cta_text' => '', 'cta_url' => ''],
            ],
            'latest_blog' => [
                'es' => ['title' => 'Diario de Viaje y Consejos Prácticos', 'subtitle' => 'Consejos de equipaje, rutas recomendadas y mejor época para viajar.', 'content' => '', 'cta_text' => 'Leer Blog de Viajes', 'cta_url' => '/es/blog'],
                'de' => ['title' => 'Marokko-Reisejournal & Planungstipps', 'subtitle' => 'Insider-Geschichten, Packlisten und saisonale Empfehlungen.', 'content' => '', 'cta_text' => 'Reiseblog Lesen', 'cta_url' => '/de/blog'],
                'it' => ['title' => 'Diario di Viaggio e Consigli Utili', 'subtitle' => 'Racconti locali, consigli per la valigia e clima ideale.', 'content' => '', 'cta_text' => 'Leggi il Blog', 'cta_url' => '/it/blog'],
                'pt' => ['title' => 'Diário de Viagem e Dicas de Planeamento', 'subtitle' => 'Guias locais, dicas de bagagem e melhores épocas.', 'content' => '', 'cta_text' => 'Ler Blog de Viagens', 'cta_url' => '/pt/blog'],
            ],
            'cta_banner' => [
                'es' => ['title' => '¿Listo Para Tu Expedición a Medida en Marruecos?', 'subtitle' => 'Cuéntanos tu viaje ideal y recibe un presupuesto personalizado en 24 horas.', 'content' => '', 'cta_text' => 'Diseñar Mi Viaje a Medida', 'cta_url' => '/es/tailor-made'],
                'de' => ['title' => 'Bereit für Ihre Individuelle Marokko-Reise?', 'subtitle' => 'Teilen Sie uns Ihre Wunschroute mit und erhalten Sie binnen 24 Stunden ein Angebot.', 'content' => '', 'cta_text' => 'Meine Reise Planen', 'cta_url' => '/de/tailor-made'],
                'it' => ['title' => 'Pronto Per la Tua Spedizione Su Misura?', 'subtitle' => 'Raccontaci il tuo itinerario ideale e ricevi un preventivo entro 24 ore.', 'content' => '', 'cta_text' => 'Crea il Mio Viaggio', 'cta_url' => '/it/tailor-made'],
                'pt' => ['title' => 'Pronto Para Sua Expedição Sob Medida?', 'subtitle' => 'Conte-nos o roteiro dos seus sonhos e receba um orçamento personalizado em 24h.', 'content' => '', 'cta_text' => 'Planear Minha Viagem', 'cta_url' => '/pt/tailor-made'],
            ],
        ];
    }

    /**
     * Destination translations for es, de, it, pt keyed by destination slug.
     *
     * @return array<string, array<string, array<string, mixed>>>
     */
    public static function destinationExtraLocales(): array
    {
        return [
            'marrakech' => [
                'es' => ['name' => 'Marrakech', 'tagline' => 'La Ciudad Roja de Palacios, Zocos y Puerta del Desierto', 'description' => '<p>Marrakech combina la energía milenaria de su medina con tranquilos riads, el Palacio de la Bahía, Jemaa el-Fna y rutas directas hacia el Alto Atlas y el Sahara.</p>', 'highlights' => ['Atardecer en Jemaa el-Fna', 'Jardín Majorelle y Museo YSL', 'Puerta al Alto Atlas y Erg Chebbi'], 'best_time' => 'Marzo–Mayo y Septiembre–Noviembre'],
                'de' => ['name' => 'Marrakesch', 'tagline' => 'Die Rote Stadt der Paläste, Souks & Tor zur Wüste', 'description' => '<p>Marrakesch verbindet jahrhundertealte Medina-Kultur mit ruhigen Riads, dem Bahia-Palast, dem Platz Djemaa el Fna und direkten Routen über den Hohen Atlas in die Sahara.</p>', 'highlights' => ['Sonnenuntergang am Djemaa el Fna', 'Jardin Majorelle & YSL Museum', 'Tor zum Hohen Atlas & Erg Chebbi'], 'best_time' => 'März–Mai & September–November'],
                'it' => ['name' => 'Marrakech', 'tagline' => 'La Città Rossa dei Palazzi, Souk e Porte del Deserto', 'description' => '<p>Marrakech unisce il fascino della sua medina secolare alla quiete dei riad, il Palazzo Bahia, piazza Jemaa el-Fna e i passi dell’Alto Atlante verso il Sahara.</p>', 'highlights' => ['Tramonto a Jemaa el-Fna', 'Giardini Majorelle e Museo YSL', 'Porta per Alto Atlante ed Erg Chebbi'], 'best_time' => 'Marzo–Maggio e Settembre–Novembre'],
                'pt' => ['name' => 'Marrakech', 'tagline' => 'A Cidade Vermelha dos Palácios, Souks e Portas do Deserto', 'description' => '<p>Marrakech mistura a vibração da medina histórica com riads serenos, Palácio Bahia, praça Jemaa el-Fna e rotas diretas pelo Alto Atlas até o Saara.</p>', 'highlights' => ['Pôr do sol em Jemaa el-Fna', 'Jardim Majorelle e Museu YSL', 'Porta de entrada para o Atlas e Erg Chebbi'], 'best_time' => 'Março–Maio e Setembro–Novembro'],
            ],
            'fes' => [
                'es' => ['name' => 'Fez', 'tagline' => 'Capital Espiritual y Medina Medieval Viva', 'description' => '<p>Viaja mil años atrás dentro de Fez el-Bali (UNESCO), hogar de la universidad más antigua del mundo y las curtidurías de Chouara.</p>', 'highlights' => ['Curtidurías tradicionales de Chouara', 'Madrasa Bou Inania y Al Quaraouiyine', 'Artesanía de cerámica y zellige'], 'best_time' => 'Abril–Junio y Septiembre–Noviembre'],
                'de' => ['name' => 'Fès', 'tagline' => 'Marokkos Spirituelle Hauptstadt & Lebendige Medina', 'description' => '<p>Tauchen Sie in das UNESCO-geschützte Fès el-Bali ein – Heimat der ältesten Universität der Welt, der Chouara-Gerbereien und kunstvoller Zellij-Keramik.</p>', 'highlights' => ['Gerbereien von Chouara', 'Bou-Inania-Madrasa & Al Quaraouiyine', 'Traditionelle Töpferei & Altstadtgassen'], 'best_time' => 'April–Juni & September–November'],
                'it' => ['name' => 'Fes', 'tagline' => 'Capitale Spirituale e Medina Medievale Viva', 'description' => '<p>Fai un salto indietro di mille anni a Fes el-Bali (UNESCO), sede della più antica università del mondo, delle concerie Chouara e dell’arte zellige.</p>', 'highlights' => ['Concerie tradizionali Chouara', 'Madrasa Bou Inania e Al Quaraouiyine', 'Ceramiche artigianali e souk'], 'best_time' => 'Aprile–Giugno e Settembre–Novembre'],
                'pt' => ['name' => 'Fez', 'tagline' => 'Capital Espiritual e Medina Medieval Viva', 'description' => '<p>Volte mil anos no tempo em Fez el-Bali (UNESCO), lar da universidade mais antiga do mundo, dos curtumes Chouara e da arte em zellige.</p>', 'highlights' => ['Curtumes tradicionais Chouara', 'Madraça Bou Inania e Al Quaraouiyine', 'Cerâmica artesanal e labirinto da medina'], 'best_time' => 'Abril–Junho e Setembro–Novembro'],
            ],
            'merzouga' => [
                'es' => ['name' => 'Merzouga', 'tagline' => 'Dunas Doradas de Erg Chebbi y Campamentos de Lujo', 'description' => '<p>Junto a las dunas gigantes de Erg Chebbi, disfruta paseos en camello al atardecer, sandboard y cenas bajo la Vía Láctea.</p>', 'highlights' => ['Paseo en camello al atardecer', 'Campamento privado de lujo', 'Música Gnawa en Khamlia'], 'best_time' => 'Octubre–Abril'],
                'de' => ['name' => 'Merzouga', 'tagline' => 'Goldene Dünen von Erg Chebbi & Luxus-Sahara-Camps', 'description' => '<p>Am Fuße der 150 Meter hohen Dünen von Erg Chebbi erleben Sie Kamelritte im Sonnenuntergang, Sandboarding und Nächte unter dem Sternenhimmel.</p>', 'highlights' => ['Sonnenuntergangs-Kamelritt auf Erg Chebbi', 'Privates Luxus-Wüstencamp', 'Gnawa-Musik im Dorf Khamlia'], 'best_time' => 'Oktober–April'],
                'it' => ['name' => 'Merzouga', 'tagline' => 'Dune Dorate di Erg Chebbi e Campi di Lusso', 'description' => '<p>Ai margini delle dune alte 150 metri di Erg Chebbi: escursioni in dromedario al tramonto, sandboard e cene sotto la Via Lattea.</p>', 'highlights' => ['Escursione in dromedario su Erg Chebbi', 'Campo tendato privato di lusso', 'Musica Gnawa a Khamlia'], 'best_time' => 'Ottobre–Aprile'],
                'pt' => ['name' => 'Merzouga', 'tagline' => 'Dunas Douradas de Erg Chebbi e Acampamentos de Luxo', 'description' => '<p>Junto às imponentes dunas de Erg Chebbi: passeios de camelo ao pôr do sol, sandboard e jantares sob a Via Láctea.</p>', 'highlights' => ['Passeio de camelo em Erg Chebbi', 'Acampamento privativo de luxo', 'Música Gnawa na vila de Khamlia'], 'best_time' => 'Outubro–Abril'],
            ],
            'casablanca' => [
                'es' => ['name' => 'Casablanca', 'tagline' => 'Puerta Atlántica y la Gran Mezquita Hassan II', 'description' => '<p>Principal aeropuerto internacional del país, con bulevares Art Déco y la majestuosa Mezquita Hassan II frente al océano Atlántico.</p>', 'highlights' => ['Mezquita Hassan II frente al mar', 'Barrio Habous y la Corniche', 'Traslados VIP desde aeropuerto'], 'best_time' => 'Todo el año'],
                'de' => ['name' => 'Casablanca', 'tagline' => 'Atlantisches Tor & Architekturwunder Hassan-II.-Moschee', 'description' => '<p>Marokkos wichtigster internationaler Flughafen verbindet Art-Déco-Boulevards mit der beeindruckenden Hassan-II.-Moschee direkt am Atlantik.</p>', 'highlights' => ['Hassan-II.-Moschee am Atlantik', 'Habous-Viertel & Corniche', 'Nahtlose VIP-Flughafentransfers'], 'best_time' => 'Ganzjährig'],
                'it' => ['name' => 'Casablanca', 'tagline' => 'Porta sull’Atlantico e Moschea di Hassan II', 'description' => '<p>Principale hub internazionale del Marocco, unisce viali Art Déco e la scenografica Moschea Hassan II affacciata sull’oceano.</p>', 'highlights' => ['Moschea Hassan II sull’Atlantico', 'Quartiere Habous e Corniche', 'Transfer aeroportuali VIP'], 'best_time' => 'Tutto l’anno'],
                'pt' => ['name' => 'Casablanca', 'tagline' => 'Portal Atlântico e a Grande Mesquita Hassan II', 'description' => '<p>Principal porta de entrada internacional, combina avenidas Art Déco com a impressionante Mesquita Hassan II sobre o Atlântico.</p>', 'highlights' => ['Mesquita Hassan II à beira-mar', 'Bairro Habous e Corniche', 'Transfers VIP de aeroporto'], 'best_time' => 'Todo o ano'],
            ],
            'chefchaouen' => [
                'es' => ['name' => 'Chefchaouen', 'tagline' => 'La Encantadora Perla Azul de las Montañas del Rif', 'description' => '<p>Escondida en el Rif, sus callejuelas azul cobalto, talleres artesanales y miradores de la Mezquita Española enamoran a cada visitante.</p>', 'highlights' => ['Callejones azules en la medina', 'Mirador de la Mezquita Española', 'Cascadas de Akchour y Ras El Maa'], 'best_time' => 'Marzo–Junio y Septiembre–Octubre'],
                'de' => ['name' => 'Chefchaouen', 'tagline' => 'Die Bezaubernde Blaue Perle des Rif-Gebirges', 'description' => '<p>Eingebettet ins Rif-Gebirge begeistert Chefchaouen mit pastellblauen Gassen, Webereien und dem Panorama-Sonnenuntergang an der Spanischen Moschee.</p>', 'highlights' => ['Blau getünchte Medina-Gassen', 'Spanische Moschee bei Sonnenuntergang', 'Ras El Maa & Akchour-Wasserfälle'], 'best_time' => 'März–Juni & September–Oktober'],
                'it' => ['name' => 'Chefchaouen', 'tagline' => 'L’Incantevole Perla Blu dei Monti del Rif', 'description' => '<p>Incastonata nel Rif, affascina con i suoi vicoli azzurri, le botteghe tessili e il tramonto dalla Moschea Spagnola.</p>', 'highlights' => ['Vicoli blu nella medina', 'Tramonto alla Moschea Spagnola', 'Cascate di Akchour e Ras El Maa'], 'best_time' => 'Marzo–Giugno e Settembre–Ottobre'],
                'pt' => ['name' => 'Chefchaouen', 'tagline' => 'A Encantadora Pérola Azul das Montanhas do Rif', 'description' => '<p>Escondida nas montanhas do Rif, encanta pelas vielas em tons de azul, oficinas de tecelagem e vista panorâmica da Mesquita Espanhola.</p>', 'highlights' => ['Vielas azuis fotogénicas', 'Panorama da Mesquita Espanhola', 'Cascatas de Akchour e Ras El Maa'], 'best_time' => 'Março–Junho e Setembro–Outubro'],
            ],
            'tangier' => [
                'es' => ['name' => 'Tánger', 'tagline' => 'Donde el Mediterráneo Se Une al Atlántico', 'description' => '<p>A pocos minutos en ferry desde España, ofrece vistas desde la Kasbah, las Cuevas de Hércules, Cabo Espartel y fácil acceso a Chefchaouen y Fez.</p>', 'highlights' => ['Cabo Espartel y Cuevas de Hércules', 'Museo de la Kasbah y Medina', 'Recogida directa en puerto y ferry'], 'best_time' => 'Abril–Octubre'],
                'de' => ['name' => 'Tanger', 'tagline' => 'Wo das Mittelmeer auf den Atlantik Trifft', 'description' => '<p>Nur eine kurze Fährfahrt von Spanien entfernt bietet Tanger die historische Kasbah, die Herkulesgrotten, Cap Spartel und direkten Zugang nach Chefchaouen.</p>', 'highlights' => ['Cap Spartel & Herkulesgrotten', 'Kasbah-Museum & Medina', 'Direkte Abholung vom Fährhafen'], 'best_time' => 'April–Oktober'],
                'it' => ['name' => 'Tangeri', 'tagline' => 'Dove il Mediterraneo Incontra l’Atlantico', 'description' => '<p>A breve traversata in traghetto dalla Spagna: Kasbah panoramica, Grotte di Ercole, Capo Spartel e accesso diretto verso Chefchaouen e Fes.</p>', 'highlights' => ['Capo Spartel e Grotte di Ercole', 'Museo della Kasbah e Medina', 'Accoglienza diretta al porto traghetti'], 'best_time' => 'Aprile–Ottobre'],
                'pt' => ['name' => 'Tânger', 'tagline' => 'Onde o Mediterrâneo Encontra o Atlântico', 'description' => '<p>A uma curta travessia de balsa da Espanha, oferece a Kasbah panorâmica, Grutas de Hércules, Cabo Espartel e ligação direta a Chefchaouen e Fez.</p>', 'highlights' => ['Cabo Espartel e Grutas de Hércules', 'Museu da Kasbah e Medina', 'Recepção direta no porto'], 'best_time' => 'Abril–Outubro'],
            ],
        ];
    }

    /**
     * Category translations for es, de, it, pt keyed by category slug.
     *
     * @return array<string, array<string, array<string, string>>>
     */
    public static function categoryExtraLocales(): array
    {
        return [
            'desert-tours' => [
                'es' => ['name' => 'Tours al Desierto', 'description' => 'Rutas en 4x4 de varios días hacia Erg Chebbi y Zagora con campamentos de lujo.'],
                'de' => ['name' => 'Wüstentouren', 'description' => 'Mehrtägige 4x4-Reisen nach Erg Chebbi und Zagora mit Übernachtung im Luxus-Camp.'],
                'it' => ['name' => 'Tour nel Deserto', 'description' => 'Spedizioni in 4x4 verso Erg Chebbi e Zagora con pernottamento in campi di lusso.'],
                'pt' => ['name' => 'Passeios ao Deserto', 'description' => 'Expedições em 4x4 para Erg Chebbi e Zagora com estadias em acampamentos de luxo.'],
            ],
            'extended-tours' => [
                'es' => ['name' => 'Grandes Circuitos', 'description' => 'Itinerarios completos de 7 a 14 días por montañas, costa atlántica y desierto.'],
                'de' => ['name' => 'Große Rundreisen', 'description' => 'Umfassende 7- bis 14-Tage-Marokko-Touren durch Berge, Küste und Wüste.'],
                'it' => ['name' => 'Grandi Circuiti', 'description' => 'Itinerari completi da 7 a 14 giorni tra montagne, costa e deserto del Sahara.'],
                'pt' => ['name' => 'Grandes Circuitos', 'description' => 'Roteiros completos de 7 a 14 dias entre montanhas, litoral atlântico e deserto.'],
            ],
            'imperial-cities' => [
                'es' => ['name' => 'Ciudades Imperiales', 'description' => 'Inmersión cultural en Marrakech, Fez, Meknes y Rabat con guías historiadores locales.'],
                'de' => ['name' => 'Königsstädte', 'description' => 'Tiefe kulturelle Entdeckungen in Marrakesch, Fès, Meknès und Rabat mit Historikern.'],
                'it' => ['name' => 'Città Imperiali', 'description' => 'Immersione culturale a Marrakech, Fes, Meknes e Rabat con guide storiche esperte.'],
                'pt' => ['name' => 'Cidades Imperiais', 'description' => 'Imersão cultural em Marrakech, Fez, Meknes e Rabat com guias locais historiadores.'],
            ],
            'day-trips' => [
                'es' => ['name' => 'Excursiones de 1 Día', 'description' => 'Escapadas privadas de jornada completa al Alto Atlas, Essaouira, Ouzoud y Agafay.'],
                'de' => ['name' => 'Tagesausflüge', 'description' => 'Ganztägige Privatausflüge in den Hohen Atlas, nach Essaouira, Ouzoud und Agafay.'],
                'it' => ['name' => 'Escursioni Giornaliere', 'description' => 'Gite private di un giorno verso Alto Atlante, Essaouira, Ouzoud e Agafay.'],
                'pt' => ['name' => 'Passeios de 1 Dia', 'description' => 'Escapadas privadas de dia inteiro ao Alto Atlas, Essaouira, Ouzoud e Agafay.'],
            ],
        ];
    }

    /**
     * Full Tour, Itinerary & FAQ translations for es, de, it, pt keyed by tour slug.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function tourExtraLocales(): array
    {
        return [
            '3-day-marrakech-to-merzouga-sahara-desert-tour' => [
                'translations' => [
                    'es' => [
                        'title' => 'Tour Privado 3 Días de Marrakech al Desierto de Merzouga',
                        'subtitle' => 'Cruza el Alto Atlas, explora Ait Benhaddou, Valle del Dades y dunas de Erg Chebbi en camello.',
                        'overview' => '<p>Nuestro circuito privado estrella de 3 días te lleva desde Marrakech por el puerto Tizi n’Tichka hasta la kasbah UNESCO de Ait Benhaddou, las gargantas del Todra y Dades, y las dunas doradas de Erg Chebbi en Merzouga.</p>',
                        'highlights' => ['4x4 Toyota Prado privado con conductor en español', 'Kasbah UNESCO de Ait Benhaddou y Ouarzazate', 'Paseo en camello al atardecer y campamento de lujo', 'Gargantas del Todra y Valle del Dades'],
                        'included' => ['Vehículo 4x4 privado con A/C y combustible', 'Chófer-guía local', '1 noche en kasbah boutique (cena y desayuno)', '1 noche en campamento de lujo con baño privado', 'Paseo en camello y sandboard en Erg Chebbi'],
                        'excluded' => ['Almuerzos y bebidas', 'Entradas a monumentos', 'Propinas'],
                        'best_time_to_visit' => 'Marzo–Mayo y Septiembre–Noviembre (Días templados, noches estrelladas)',
                        'expected_temperature' => '22°C – 28°C de día / 8°C – 14°C de noche',
                        'quick_packing_tip' => 'Lleva un pañuelo ligero para la arena, gafas de sol y un polar fino para la noche en el Sahara.',
                        'departure_info' => 'Salida privada diaria a las 8:00 AM desde tu riad en Marrakech.',
                    ],
                    'de' => [
                        'title' => '3-Tage Privattour ab Marrakesch in die Sahara-Wüste Merzouga',
                        'subtitle' => 'Über den Hohen Atlas nach Aït Benhaddou, ins Dades-Tal und auf Kamelen zu den Dünen von Erg Chebbi.',
                        'overview' => '<p>Unsere beliebteste 3-Tage-Wüstentour führt Sie von Marrakesch über den Pass Tizi n’Tichka zur UNESCO-Kasbah Aït Benhaddou, durch die Todra-Schlucht bis tief in die Dünen von Merzouga.</p>',
                        'highlights' => ['Privater Toyota Prado 4x4 mit erfahrenem Fahrer', 'UNESCO-Kasbah Aït Benhaddou & Ouarzazate', 'Kamelritt zum Sonnenuntergang & Luxus-Wüstencamp', 'Beeindruckende Todra- und Dades-Schluchten'],
                        'included' => ['Klimatisierter Privat-4x4 inkl. Kraftstoff', 'Mehrsprachiger Fahrer-Guide', '1 Nacht Boutique-Kasbah (Halbpension)', '1 Nacht Luxus-Camp mit eigenem Bad', 'Kamelritt & Sandboarding'],
                        'excluded' => ['Mittagessen & Getränke', 'Eintrittsgelder', 'Trinkgelder'],
                        'best_time_to_visit' => 'März–Mai & September–November',
                        'expected_temperature' => '22°C – 28°C tagsüber / 8°C – 14°C nachts',
                        'quick_packing_tip' => 'Nehmen Sie ein leichtes Tuch, Sonnenbrille, bequeme Schuhe und eine Fleecejacke für kühle Wüstenabende mit.',
                        'departure_info' => 'Tägliche private Abholung um 08:00 Uhr ab Ihrem Riad in Marrakesch.',
                    ],
                    'it' => [
                        'title' => 'Tour Privato 3 Giorni da Marrakech al Deserto di Merzouga',
                        'subtitle' => 'Attraversa l’Alto Atlante, scopri Aït Benhaddou, la Valle del Dades e cavalca i cammelli a Erg Chebbi.',
                        'overview' => '<p>Il nostro tour privato simbolo di 3 giorni ti porta da Marrakech attraverso il passo Tizi n’Tichka fino alla kasbah UNESCO di Aït Benhaddou, le gole del Todra e del Dades fino alle dune dorate di Merzouga.</p>',
                        'highlights' => ['Fuoristrada 4x4 privato con autista parlante italiano', 'Kasbah UNESCO di Aït Benhaddou', 'Tramonto in dromedario e campo tendato di lusso', 'Spettacolari gole del Todra e Dades'],
                        'included' => ['Veicolo 4x4 privato climatizzato e carburante', 'Autista-guida locale', '1 notte in kasbah di charme (cena e colazione)', '1 notte in campo tendato di lusso con bagno privato', 'Escursione in dromedario e sandboard'],
                        'excluded' => ['Pranzi e bevande', 'Biglietti d’ingresso', 'Mance'],
                        'best_time_to_visit' => 'Marzo–Maggio e Settembre–Novembre',
                        'expected_temperature' => '22°C – 28°C giorno / 8°C – 14°C notte',
                        'quick_packing_tip' => 'Porta una sciarpa leggera per il vento del deserto, occhiali da sole e una felpa per le serate stellate.',
                        'departure_info' => 'Partenza privata ogni giorno alle 08:00 dal tuo riad a Marrakech.',
                    ],
                    'pt' => [
                        'title' => 'Tour Privado 3 Dias de Marrakech ao Deserto de Merzouga',
                        'subtitle' => 'Atravesse o Alto Atlas, explore Aït Benhaddou, o Vale do Dadès e passeie de camelo em Erg Chebbi.',
                        'overview' => '<p>Nosso circuito privado de 3 dias leva você de Marrakech pelo passo Tizi n’Tichka até a kasbah UNESCO de Aït Benhaddou, gargantas de Todra e Dadès, até as dunas douradas de Merzouga.</p>',
                        'highlights' => ['4x4 Toyota Prado privado', 'Kasbah UNESCO de Aït Benhaddou e Ouarzazate', 'Passeio de camelo ao pôr do sol e acampamento de luxo', 'Desfiladeiros de Todra e Vale do Dadès'],
                        'included' => ['Veículo 4x4 privado com ar-condicionado e combustível', 'Motorista-guia local', '1 noite em kasbah boutique (jantar e café)', '1 noite em acampamento de luxo com banheiro privativo', 'Passeio de camelo e sandboard'],
                        'excluded' => ['Almoços e bebidas', 'Ingressos de monumentos', 'Gorjetas'],
                        'best_time_to_visit' => 'Março–Maio e Setembro–Novembro',
                        'expected_temperature' => '22°C – 28°C dia / 8°C – 14°C noite',
                        'quick_packing_tip' => 'Leve lenço leve para o deserto, óculos escuros e um agasalho confortável para a noite estrelada.',
                        'departure_info' => 'Saída privada diária às 08h00 do seu riad em Marrakech.',
                    ],
                ],
                'itineraries' => [
                    1 => [
                        'es' => ['title' => 'Marrakech – Alto Atlas – Ait Benhaddou – Valle del Dades', 'description' => 'Salida a las 8:00 AM cruzando el puerto Tizi n’Tichka (2.260 m). Visita a la ciudadela fortificada de Ait Benhaddou y llegada al Valle del Dades.', 'overnight' => 'Kasbah boutique en Dades', 'meals' => 'Cena y Desayuno'],
                        'de' => ['title' => 'Marrakesch – Hoher Atlas – Aït Benhaddou – Dades-Tal', 'description' => 'Abfahrt um 08:00 Uhr über den Tizi n’Tichka-Pass (2.260 m), Besuch der Lehmfestung Aït Benhaddou und Weiterfahrt ins Dades-Tal.', 'overnight' => 'Boutique-Kasbah im Dades-Tal', 'meals' => 'Abendessen & Frühstück'],
                        'it' => ['title' => 'Marrakech – Alto Atlante – Aït Benhaddou – Valle del Dades', 'description' => 'Partenza alle 08:00 sul passo Tizi n’Tichka (2.260 m), visita guidata ad Aït Benhaddou e arrivo nella Valle del Dades.', 'overnight' => 'Kasbah di charme nel Dades', 'meals' => 'Cena e Colazione'],
                        'pt' => ['title' => 'Marrakech – Alto Atlas – Aït Benhaddou – Vale do Dadès', 'description' => 'Saída às 08h00 cruzando o passo Tizi n’Tichka (2.260 m), visita à cidadela de Aït Benhaddou e chegada ao Vale do Dadès.', 'overnight' => 'Kasbah boutique no Dadès', 'meals' => 'Jantar e Café da manhã'],
                    ],
                    2 => [
                        'es' => ['title' => 'Dades – Gargantas del Todra – Dunas de Merzouga', 'description' => 'Caminata bajo paredes de 300 metros en el Todra antes de llegar a Merzouga para cabalgar en camello hasta el campamento de lujo.', 'overnight' => 'Campamento de Lujo en el Sahara', 'meals' => 'Desayuno y Cena'],
                        'de' => ['title' => 'Dades – Todra-Schlucht – Merzouga Erg Chebbi', 'description' => 'Spaziergang zwischen 300 m hohen Felswänden in Todra, anschließend Kamelritt in den Sonnenuntergang zum Luxus-Camp.', 'overnight' => 'Luxus-Wüstencamp mit Bad', 'meals' => 'Frühstück & Abendessen'],
                        'it' => ['title' => 'Dades – Gole del Todra – Dune di Merzouga', 'description' => 'Passeggiata tra le pareti di 300 m del Todra e proseguimento verso Merzouga per il tramonto in dromedario sulle dune.', 'overnight' => 'Campo tendato di lusso', 'meals' => 'Colazione e Cena'],
                        'pt' => ['title' => 'Dadès – Gargantas de Todra – Dunas de Merzouga', 'description' => 'Caminhada entre paredões de 300 m em Todra e chegada a Merzouga para passeio de camelo ao pôr do sol em Erg Chebbi.', 'overnight' => 'Acampamento de luxo no Saara', 'meals' => 'Café da manhã e Jantar'],
                    ],
                    3 => [
                        'es' => ['title' => 'Amanecer en Merzouga – Valle del Draa – Marrakech', 'description' => 'Disfruta el amanecer sobre las dunas, desayuna en el campamento y regresa vía Alnif y el Anti-Atlas hacia Marrakech.', 'overnight' => 'Regreso a tu Riad en Marrakech', 'meals' => 'Desayuno'],
                        'de' => ['title' => 'Sonnenaufgang Merzouga – Draa-Tal – Marrakesch', 'description' => 'Erleben Sie den Sonnenaufgang über den Dünen und reisen Sie über Alnif und den Anti-Atlas zurück nach Marrakesch.', 'overnight' => 'Transfer zu Ihrem Riad in Marrakesch', 'meals' => 'Frühstück'],
                        'it' => ['title' => 'Alba a Merzouga – Valle del Draa – Marrakech', 'description' => 'Risveglio all’alba sulle dune del Sahara, colazione al campo e rientro panoramico verso Marrakech.', 'overnight' => 'Rientro in Riad a Marrakech', 'meals' => 'Colazione'],
                        'pt' => ['title' => 'Nascer do Sol em Merzouga – Vale do Draa – Marrakech', 'description' => 'Contemple o amanhecer sobre as dunas douradas e retorne pelo Anti-Atlas até o seu riad em Marrakech.', 'overnight' => 'Retorno ao Riad em Marrakech', 'meals' => 'Café da manhã'],
                    ],
                ],
                'faqs' => [
                    [
                        'es' => ['question' => '¿Las tiendas del campamento tienen baño privado?', 'answer' => '¡Sí! Todas nuestras jaimas de lujo cuentan con camas cómodas, ducha privada con agua caliente, inodoro y electricidad.'],
                        'de' => ['question' => 'Haben die Zelte im Wüstencamp ein eigenes Bad?', 'answer' => 'Ja! Alle Luxuszelte verfügen über echte Betten, ein eigenes Bad mit Warmwasserdusche, WC und Stromanschluss.'],
                        'it' => ['question' => 'Le tende del campo hanno il bagno privato?', 'answer' => 'Sì! Tutte le nostre tende di lusso dispongono di letti veri, bagno privato con doccia calda, WC ed elettricità.'],
                        'pt' => ['question' => 'As tendas do acampamento têm banheiro privativo?', 'answer' => 'Sim! Todas as tendas de luxo oferecem camas confortáveis, chuveiro quente privado, banheiro completo e eletricidade.'],
                    ],
                    [
                        'es' => ['question' => '¿Podemos ir en 4x4 al campamento en vez de en camello?', 'answer' => 'Por supuesto, nuestro 4x4 puede llevarte directamente al campamento sin coste adicional.'],
                        'de' => ['question' => 'Können wir statt mit dem Kamel auch per 4x4 ins Camp fahren?', 'answer' => 'Selbstverständlich! Unser 4x4 bringt Sie auf Wunsch direkt und ohne Aufpreis bis zum Camp.'],
                        'it' => ['question' => 'Possiamo raggiungere il campo in 4x4 invece che in cammello?', 'answer' => 'Certamente, il nostro 4x4 può portarti direttamente al campo tendato senza costi aggiuntivi.'],
                        'pt' => ['question' => 'Podemos ir de 4x4 até o acampamento em vez de camelo?', 'answer' => 'Claro! Nosso 4x4 leva você diretamente até o acampamento sem nenhum custo extra.'],
                    ],
                ],
            ],
            '4-day-marrakech-to-fes-desert-expedition' => [
                'translations' => [
                    'es' => [
                        'title' => 'Expedición 4 Días Marrakech a Fez por el Sahara y Valle del Ziz',
                        'subtitle' => 'Ruta fluida conectando dos ciudades imperiales pasando por Dades, Merzouga y bosques de cedros.',
                        'overview' => '<p>Viaja sin retroceder desde Marrakech hasta Fez disfrutando del Alto Atlas, Ait Benhaddou, Merzouga y los cedros de Azrou.</p>',
                        'highlights' => ['Sin vuelta atrás: finaliza en Fez', 'Noche mágica en Erg Chebbi', 'Bosque de cedros de Azrou y monos de Berbería', 'Valle del Ziz e Ifrane'],
                        'included' => ['4x4 privado y combustible', 'Chófer-guía local', '3 noches en media pensión', 'Paseo en camello'],
                        'excluded' => ['Almuerzos y bebidas', 'Entradas a monumentos'],
                        'best_time_to_visit' => 'Febrero–Mayo y Septiembre–Diciembre',
                        'expected_temperature' => '18°C – 26°C',
                        'quick_packing_tip' => 'Incluye una chaqueta ligera para cruzar el Medio Atlas por Azrou e Ifrane.',
                        'departure_info' => 'Recogida a las 8:00 AM en Marrakech y llegada a Fez hacia las 5:00 PM.',
                    ],
                    'de' => [
                        'title' => '4-Tage Expedition Marrakesch nach Fès durch Sahara & Ziz-Tal',
                        'subtitle' => 'Nahtlose Einweg-Route zwischen zwei Königsstädten über Dades, Merzouga und den Zedernwald.',
                        'overview' => '<p>Reisen Sie entspannt von Marrakesch nach Fès über Aït Benhaddou, Todra, Merzouga und die grüne Ziz-Oase.</p>',
                        'highlights' => ['Kein Zurückfahren: Direktziel Fès', 'Nacht unter Sternen in Erg Chebbi', 'Zedernwald von Azrou & Berberaffen', 'Ziz-Palmental & Ifrane'],
                        'included' => ['Privater 4x4 inkl. Kraftstoff', 'Fahrer-Guide', '3 Nächte inkl. Halbpension', 'Kamelritt zum Sonnenuntergang'],
                        'excluded' => ['Mittagessen & Getränke', 'Eintrittstickets'],
                        'best_time_to_visit' => 'Februar–Mai & September–Dezember',
                        'expected_temperature' => '18°C – 26°C',
                        'quick_packing_tip' => 'Packen Sie eine warme Lage für die Bergpässe des Mittleren Atlas ein.',
                        'departure_info' => 'Abholung 08:00 Uhr in Marrakesch, Ankunft gegen 17:00 Uhr in Fès.',
                    ],
                    'it' => [
                        'title' => 'Spedizione 4 Giorni da Marrakech a Fes nel Deserto di Merzouga',
                        'subtitle' => 'Collega due città imperiali senza tornare indietro tra Dades, Sahara e foreste di cedri.',
                        'overview' => '<p>Viaggia comodamente da Marrakech a Fes attraversando Aït Benhaddou, le gole del Todra, le dune di Erg Chebbi e la valle dello Ziz.</p>',
                        'highlights' => ['Itinerario fluido fino a Fes', 'Notte sotto le stelle a Erg Chebbi', 'Foresta di cedri di Azrou e bertucce', 'Valle dello Ziz e Ifrane'],
                        'included' => ['4x4 privato con carburante', 'Autista-guida esperto', '3 notti in mezza pensione', 'Escursione in dromedario'],
                        'excluded' => ['Pranzi e bevande', 'Ingressi monumenti'],
                        'best_time_to_visit' => 'Febbraio–Maggio e Settembre–Dicembre',
                        'expected_temperature' => '18°C – 26°C',
                        'quick_packing_tip' => 'Porta una giacca leggera per il tratto fresco del Medio Atlante ad Azrou.',
                        'departure_info' => 'Partenza alle 08:00 da Marrakech e arrivo al riad di Fes verso le 17:00.',
                    ],
                    'pt' => [
                        'title' => 'Expedição 4 Dias de Marrakech a Fez pelo Saara e Vale do Ziz',
                        'subtitle' => 'Ligue duas cidades imperiais sem retorno por Dadès, Merzouga e florestas de cedros.',
                        'overview' => '<p>Viaje com calma de Marrakech a Fez passando por Aït Benhaddou, gargantas de Todra, Erg Chebbi e o oásis do Ziz.</p>',
                        'highlights' => ['Sem voltar pelo mesmo caminho: fim em Fez', 'Noite mágica em Erg Chebbi', 'Floresta de cedros de Azrou', 'Vale do Ziz e Ifrane'],
                        'included' => ['4x4 privado e combustível', 'Motorista-guia local', '3 noites com meia pensão', 'Passeio de camelo'],
                        'excluded' => ['Almoços e bebidas', 'Ingressos'],
                        'best_time_to_visit' => 'Fevereiro–Maio e Setembro–Dezembro',
                        'expected_temperature' => '18°C – 26°C',
                        'quick_packing_tip' => 'Leve um casaco para a travessia do Médio Atlas em Azrou e Ifrane.',
                        'departure_info' => 'Saída às 08h00 em Marrakech e chegada ao seu riad em Fez por volta das 17h00.',
                    ],
                ],
                'itineraries' => [
                    1 => ['es' => ['title' => 'Marrakech – Ait Benhaddou – Valle del Dades', 'description' => 'Cruce del Alto Atlas, visita a Ait Benhaddou y noche en el Valle del Dades.', 'overnight' => 'Riad en Dades', 'meals' => 'Cena y Desayuno'], 'de' => ['title' => 'Marrakesch – Aït Benhaddou – Dades-Tal', 'description' => 'Überquerung des Hohen Atlas, Besuch in Aït Benhaddou und Übernachtung im Dades-Tal.', 'overnight' => 'Dades Riad', 'meals' => 'Abendessen & Frühstück'], 'it' => ['title' => 'Marrakech – Aït Benhaddou – Valle del Dades', 'description' => 'Attraversamento dell’Alto Atlante, visita ad Aït Benhaddou e notte nel Dades.', 'overnight' => 'Riad Dades', 'meals' => 'Cena e Colazione'], 'pt' => ['title' => 'Marrakech – Aït Benhaddou – Vale do Dadès', 'description' => 'Travessia do Alto Atlas, visita a Aït Benhaddou e pernoite no Vale do Dadès.', 'overnight' => 'Riad Dadès', 'meals' => 'Jantar e Café']],
                    2 => ['es' => ['title' => 'Dades – Gargantas del Todra – Merzouga', 'description' => 'Paseo por las gargantas del Todra y llegada a Merzouga para ver la puesta de sol en dromedario.', 'overnight' => 'Campamento de Lujo Sahara', 'meals' => 'Desayuno y Cena'], 'de' => ['title' => 'Dades – Todra-Schlucht – Merzouga', 'description' => 'Besuch der Todra-Schlucht und Kamelritt in den Dünen von Erg Chebbi.', 'overnight' => 'Luxus-Sahara-Camp', 'meals' => 'Frühstück & Abendessen'], 'it' => ['title' => 'Dades – Gole del Todra – Merzouga', 'description' => 'Sosta alle gole del Todra e arrivo a Merzouga per il tramonto tra le dune.', 'overnight' => 'Campo tendato di lusso', 'meals' => 'Colazione e Cena'], 'pt' => ['title' => 'Dadès – Gargantas de Todra – Merzouga', 'description' => 'Caminhada no desfiladeiro de Todra e chegada a Merzouga para pôr do sol nas dunas.', 'overnight' => 'Acampamento de Luxo', 'meals' => 'Café e Jantar']],
                    3 => ['es' => ['title' => 'Merzouga – Khamlia – Valle del Ziz – Midelt', 'description' => 'Amanecer en las dunas, música Gnawa y ruta panorámica por el Valle del Ziz hasta Midelt.', 'overnight' => 'Hotel Kasbah Midelt', 'meals' => 'Desayuno y Cena'], 'de' => ['title' => 'Merzouga – Khamlia – Ziz-Tal – Midelt', 'description' => 'Sonnenaufgang in den Dünen, Gnawa-Musik und Fahrt durch das Ziz-Tal nach Midelt.', 'overnight' => 'Kasbah Hotel Midelt', 'meals' => 'Frühstück & Abendessen'], 'it' => ['title' => 'Merzouga – Khamlia – Valle dello Ziz – Midelt', 'description' => 'Alba sulle dune, musica Gnawa e risalita panoramica della valle dello Ziz fino a Midelt.', 'overnight' => 'Hotel Kasbah Midelt', 'meals' => 'Colazione e Cena'], 'pt' => ['title' => 'Merzouga – Khamlia – Vale do Ziz – Midelt', 'description' => 'Amanhecer no deserto, música Gnawa e subida pelo Vale do Ziz até Midelt.', 'overnight' => 'Hotel Kasbah Midelt', 'meals' => 'Café e Jantar']],
                    4 => ['es' => ['title' => 'Midelt – Bosque de Cedros de Azrou – Ifrane – Fez', 'description' => 'Encuentro con los monos de Berbería en Azrou, parada en Ifrane y llegada a tu riad en Fez.', 'overnight' => 'Llegada a Fez', 'meals' => 'Desayuno'], 'de' => ['title' => 'Midelt – Zedernwald Azrou – Ifrane – Fès', 'description' => 'Wilde Berberaffen im Zedernwald von Azrou, Pause in Ifrane und Ankunft in Fès.', 'overnight' => 'Transfer zum Riad in Fès', 'meals' => 'Frühstück'], 'it' => ['title' => 'Midelt – Foresta di Cedri di Azrou – Ifrane – Fes', 'description' => 'Incontro con le bertucce nella foresta di cedri di Azrou, sosta a Ifrane e arrivo a Fes.', 'overnight' => 'Arrivo a Fes', 'meals' => 'Colazione'], 'pt' => ['title' => 'Midelt – Floresta de Cedros de Azrou – Ifrane – Fez', 'description' => 'Macacos-da-barbária nos cedros de Azrou, parada em Ifrane e chegada a Fez.', 'overnight' => 'Chegada em Fez', 'meals' => 'Café da manhã']],
                ],
                'faqs' => [
                    [
                        'es' => ['question' => '¿Se puede realizar este tour a la inversa desde Fez hasta Marrakech?', 'answer' => 'Sí, operamos el mismo circuito de 4 días en ambos sentidos con el mismo nivel de lujo.'],
                        'de' => ['question' => 'Ist diese Tour auch umgekehrt von Fès nach Marrakesch buchbar?', 'answer' => 'Ja, wir bieten diese 4-Tage-Route in beide Richtungen mit denselben Luxus-Unterkünften an.'],
                        'it' => ['question' => 'È possibile fare questo tour al contrario da Fes a Marrakech?', 'answer' => 'Sì! Organizziamo esattamente lo stesso itinerario anche in direzione Fes–Marrakech.'],
                        'pt' => ['question' => 'É possível fazer este passeio no sentido inverso de Fez a Marrakech?', 'answer' => 'Sim! Operamos exatamente o mesmo roteiro nos dois sentidos com o mesmo padrão de luxo.'],
                    ],
                ],
            ],
            '8-day-imperial-cities-chefchaouen-sahara-grand-circuit' => [
                'translations' => [
                    'es' => [
                        'title' => 'Gran Circuito Marruecos 8 Días: Casablanca, Chefchaouen, Fez y Sahara',
                        'subtitle' => 'El viaje completo ideal por la perla azul, ciudades imperiales y dunas del Sahara.',
                        'overview' => '<p>Pensado para viajeros internacionales, este circuito de 8 días une Casablanca, Rabat, Chefchaouen, Volubilis, Fez, Merzouga y Marrakech.</p>',
                        'highlights' => ['Mezquita Hassan II y Rabat', 'Noche en Chefchaouen', 'Visitas guiadas en Fez y Marrakech', 'Noche estrellada en Erg Chebbi'],
                        'included' => ['Traslados aeropuerto incluidos', 'Vehículo privado de lujo', '7 noches en riads 4*/5* y campamento', 'Guías oficiales en Fez y Marrakech'],
                        'excluded' => ['Vuelos internacionales', 'Almuerzos y entradas'],
                        'best_time_to_visit' => 'Marzo–Junio y Septiembre–Noviembre',
                        'expected_temperature' => '20°C – 29°C',
                        'quick_packing_tip' => 'Calzado cómodo para recorrer las medinas históricas y campamentos.',
                        'departure_info' => 'Recogida personalizada en el aeropuerto de Casablanca CMN.',
                    ],
                    'de' => [
                        'title' => '8-Tage Große Marokko-Rundreise: Casablanca, Chefchaouen, Fès & Sahara',
                        'subtitle' => 'Die perfekte Erstbesucher-Route durch die blaue Perle, Königsstädte & Wüstendünen.',
                        'overview' => '<p>Diese 8-tägige Privatreise verbindet nahtlos Casablanca, Rabat, Chefchaouen, Volubilis, Fès, die Sahara und Marrakesch.</p>',
                        'highlights' => ['Hassan-II.-Moschee & Rabat', 'Übernachtung in Chefchaouen', 'Geführte Touren in Fès & Marrakesch', 'Luxus-Wüstencamp Erg Chebbi'],
                        'included' => ['Flughafentransfers', 'Privates Luxusfahrzeug', '7 Nächte ausgewählte Riads & Camp', 'Lokale Guides in Fès & Marrakesch'],
                        'excluded' => ['Internationale Flüge', 'Mittagessen & Eintritte'],
                        'best_time_to_visit' => 'März–Juni & September–November',
                        'expected_temperature' => '20°C – 29°C',
                        'quick_packing_tip' => 'Bequeme Schlupfschuhe eignen sich ideal für Medinas und Moscheebesuche.',
                        'departure_info' => 'Begrüßung direkt am Flughafen Casablanca CMN.',
                    ],
                    'it' => [
                        'title' => 'Gran Tour Marocco 8 Giorni: Casablanca, Chefchaouen, Fes e Sahara',
                        'subtitle' => 'L’itinerario perfetto tra la perla blu, le città imperiali e le dune del Sahara.',
                        'overview' => '<p>Un circuito privato di 8 giorni che unisce Casablanca, Rabat, Chefchaouen, Volubilis, Fes, Merzouga e Marrakech.</p>',
                        'highlights' => ['Moschea Hassan II e Rabat', 'Notte a Chefchaouen la città blu', 'Visite guidate di Fes e Marrakech', 'Campo di lusso nel Sahara'],
                        'included' => ['Transfer aeroportuali', 'Veicolo privato di lusso', '7 notti in riad 4*/5* e campo nel deserto', 'Guide locali ufficiali'],
                        'excluded' => ['Voli internazionali', 'Pranzi e biglietti'],
                        'best_time_to_visit' => 'Marzo–Giugno e Settembre–Novembre',
                        'expected_temperature' => '20°C – 29°C',
                        'quick_packing_tip' => 'Scarpe comode per esplorare le medine e visitare i monumenti storici.',
                        'departure_info' => 'Accoglienza privata all’aeroporto di Casablanca CMN.',
                    ],
                    'pt' => [
                        'title' => 'Grande Circuito Marrocos 8 Dias: Casablanca, Chefchaouen, Fez e Saara',
                        'subtitle' => 'O roteiro perfeito pela pérola azul, cidades imperiais e dunas do Saara.',
                        'overview' => '<p>Este circuito privado de 8 dias liga Casablanca, Rabat, Chefchaouen, Volubilis, Fez, Merzouga e Marrakech com total conforto.</p>',
                        'highlights' => ['Mesquita Hassan II e Rabat', 'Pernoite em Chefchaouen', 'Visitas guiadas em Fez e Marrakech', 'Acampamento de luxo em Erg Chebbi'],
                        'included' => ['Transfers de aeroporto', 'Veículo privado de luxo', '7 noites em riads 4*/5* e deserto', 'Guias oficiais em Fez e Marrakech'],
                        'excluded' => ['Voos internacionais', 'Almoços e ingressos'],
                        'best_time_to_visit' => 'Março–Junho e Setembro–Novembro',
                        'expected_temperature' => '20°C – 29°C',
                        'quick_packing_tip' => 'Calçados confortáveis facilitam os passeios nas medinas e monumentos.',
                        'departure_info' => 'Recepção no aeroporto internacional de Casablanca CMN.',
                    ],
                ],
                'itineraries' => [
                    1 => ['es' => ['title' => 'Llegada a Casablanca – Rabat', 'description' => 'Recepción en el aeropuerto, Mezquita Hassan II y traslado costero a Rabat.', 'overnight' => 'Riad Rabat', 'meals' => 'Desayuno'], 'de' => ['title' => 'Ankunft Casablanca – Rabat', 'description' => 'Abholung am Flughafen, Hassan-II.-Moschee und Fahrt nach Rabat.', 'overnight' => 'Riad Rabat', 'meals' => 'Frühstück'], 'it' => ['title' => 'Arrivo Casablanca – Rabat', 'description' => 'Accoglienza in aeroporto, visita alla Moschea Hassan II e arrivo a Rabat.', 'overnight' => 'Riad Rabat', 'meals' => 'Colazione'], 'pt' => ['title' => 'Chegada em Casablanca – Rabat', 'description' => 'Recepção no aeroporto, visita à Mesquita Hassan II e viagem até Rabat.', 'overnight' => 'Riad Rabat', 'meals' => 'Café da manhã']],
                    2 => ['es' => ['title' => 'Rabat – Medina Azul de Chefchaouen', 'description' => 'Ruta hacia el Rif y paseo por las callejuelas azules de Chefchaouen.', 'overnight' => 'Riad Chefchaouen', 'meals' => 'Desayuno'], 'de' => ['title' => 'Rabat – Chefchaouen Blaue Medina', 'description' => 'Fahrt ins Rif-Gebirge und Entdeckung der blauen Gassen.', 'overnight' => 'Riad Chefchaouen', 'meals' => 'Frühstück'], 'it' => ['title' => 'Rabat – Medina Blu di Chefchaouen', 'description' => 'Partenza verso il Rif e passeggiata nei vicoli azzurri di Chefchaouen.', 'overnight' => 'Riad Chefchaouen', 'meals' => 'Colazione'], 'pt' => ['title' => 'Rabat – Medina Azul de Chefchaouen', 'description' => 'Viagem para as montanhas do Rif e passeio pelas ruas azuis.', 'overnight' => 'Riad Chefchaouen', 'meals' => 'Café da manhã']],
                    3 => ['es' => ['title' => 'Chefchaouen – Volubilis – Meknes – Fez', 'description' => 'Visita las ruinas romanas de Volubilis y Meknes antes de llegar a Fez.', 'overnight' => 'Riad Fez', 'meals' => 'Desayuno'], 'de' => ['title' => 'Chefchaouen – Volubilis – Meknès – Fès', 'description' => 'Besuch der römischen Stätte Volubilis und Meknès vor Ankunft in Fès.', 'overnight' => 'Riad Fès', 'meals' => 'Frühstück'], 'it' => ['title' => 'Chefchaouen – Volubilis – Meknes – Fes', 'description' => 'Esplorazione dei mosaici romani di Volubilis e Meknes fino a Fes.', 'overnight' => 'Riad Fes', 'meals' => 'Colazione'], 'pt' => ['title' => 'Chefchaouen – Volubilis – Meknes – Fez', 'description' => 'Visita às ruínas romanas de Volubilis e Meknes antes de chegar a Fez.', 'overnight' => 'Riad Fez', 'meals' => 'Café da manhã']],
                    4 => ['es' => ['title' => 'Visita Guiada Cultural en Fez', 'description' => 'Jornada completa con guía oficial por Fez el-Bali, curtidurías y zocos.', 'overnight' => 'Riad Fez', 'meals' => 'Desayuno'], 'de' => ['title' => 'Geführte Stadterkundung in Fès', 'description' => 'Ganztagestour mit Historiker durch Gerbereien, Medresen und Souks.', 'overnight' => 'Riad Fès', 'meals' => 'Frühstück'], 'it' => ['title' => 'Visita Guidata Completa di Fes', 'description' => 'Intera giornata con guida autorizzata tra concerie, madrase e souk di Fes.', 'overnight' => 'Riad Fes', 'meals' => 'Colazione'], 'pt' => ['title' => 'Imersão Cultural Guiada em Fez', 'description' => 'Dia inteiro com guia oficial pelos curtumes, madraças e souks de Fez.', 'overnight' => 'Riad Fez', 'meals' => 'Café da manhã']],
                ],
                'faqs' => [
                    [
                        'es' => ['question' => '¿Podemos regresar al aeropuerto de Casablanca el día 8?', 'answer' => 'Sí, el día 8 incluimos traslado directo por autopista hacia el aeropuerto de Casablanca CMN o Marrakech RAK.'],
                        'de' => ['question' => 'Können wir am 8. Tag zurück zum Flughafen Casablanca fahren?', 'answer' => 'Ja, am 8. Tag bringen wir Sie bequem über die Autobahn direkt zum Flughafen Casablanca CMN oder Marrakesch.'],
                        'it' => ['question' => 'Possiamo rientrare all’aeroporto di Casablanca l’ottavo giorno?', 'answer' => 'Sì, garantiamo il transfer diretto verso l’aeroporto di Casablanca CMN o Marrakech in base al tuo volo.'],
                        'pt' => ['question' => 'Podemos encerrar no aeroporto de Casablanca no 8º dia?', 'answer' => 'Sim! No 8º dia fazemos o transfer pela autoestrada diretamente para Casablanca CMN ou Marrakech RAK.'],
                    ],
                ],
            ],
            '1-day-high-atlas-mountains-imlil-and-berber-villages' => [
                'translations' => [
                    'es' => [
                        'title' => 'Excursión de 1 Día al Alto Atlas, Valle de Imlil y Pueblos Bereberes',
                        'subtitle' => 'Escapa de la ciudad hacia cascadas, valles de nogales y un tajín casero bereber.',
                        'overview' => '<p>A solo 90 minutos de Marrakech, sube a las faldas del Parque Nacional del Toubkal y disfruta una caminata guiada por pueblos bereberes con almuerzo panorámico.</p>',
                        'highlights' => ['Caminata guiada por Imlil y Aroumd', 'Almuerzo tradicional en terraza', 'Cooperativa femenina de argán'],
                        'included' => ['Transporte privado ida y vuelta', 'Guía de montaña local', 'Almuerzo bereber y té a la menta'],
                        'excluded' => ['Bebidas adicionales y propinas'],
                        'best_time_to_visit' => 'Todo el año',
                        'expected_temperature' => '16°C – 24°C',
                        'quick_packing_tip' => 'Usa zapatillas cómodas con buen agarre para senderos de montaña.',
                        'departure_info' => 'Salida a las 9:00 AM desde Marrakech, regreso a las 5:00 PM.',
                    ],
                    'de' => [
                        'title' => 'Tagesausflug Hoher Atlas, Imlil-Tal & Berberdörfer',
                        'subtitle' => 'Entfliehen Sie der Stadt zu Wasserfällen, Walnusstälern und einer hausgemachten Berber-Tajine.',
                        'overview' => '<p>Nur 90 Minuten südlich von Marrakesch wandern Sie durch malerische Berberdörfer am Fuße des Toubkal und genießen ein Mittagessen mit Panoramablick.</p>',
                        'highlights' => ['Geführte Wanderung in Imlil & Aroumd', 'Hausgemachtes Berber-Mittagessen', 'Frauen-Arganöl-Kooperative'],
                        'included' => ['Privater Hin- und Rücktransfer', 'Lokaler Bergführer', 'Berber-Mittagessen & Minztee'],
                        'excluded' => ['Zusätzliche Getränke & Trinkgeld'],
                        'best_time_to_visit' => 'Ganzjährig',
                        'expected_temperature' => '16°C – 24°C',
                        'quick_packing_tip' => 'Tragen Sie griffige Turn- oder Wanderschuhe für Bergpfade.',
                        'departure_info' => 'Abholung 09:00 Uhr in Marrakesch, Rückkehr ca. 17:00 Uhr.',
                    ],
                    'it' => [
                        'title' => 'Escursione Giornaliera Alto Atlante, Valle di Imlil e Villaggi Berberi',
                        'subtitle' => 'Fuga dalla città tra cascate, valli verdissime e pranzo tradizionale berbero.',
                        'overview' => '<p>A soli 90 minuti da Marrakech, raggiungi le pendici del Monte Toubkal per una passeggiata guidata tra i villaggi berberi e un pranzo con vista.</p>',
                        'highlights' => ['Passeggiata guidata a Imlil e Aroumd', 'Pranzo berbero in terrazza panoramica', 'Cooperativa femminile olio di argan'],
                        'included' => ['Trasporto privato A/R', 'Guida locale di montagna', 'Pranzo tipico e tè alla menta'],
                        'excluded' => ['Bevande extra'],
                        'best_time_to_visit' => 'Tutto l’anno',
                        'expected_temperature' => '16°C – 24°C',
                        'quick_packing_tip' => 'Indossa scarpe da ginnastica o trekking comode per i sentieri.',
                        'departure_info' => 'Partenza alle 09:00 da Marrakech, rientro verso le 17:00.',
                    ],
                    'pt' => [
                        'title' => 'Passeio de 1 Dia no Alto Atlas, Vale de Imlil e Aldeias Berberes',
                        'subtitle' => 'Fuja da cidade para cachoeiras, vales arborizados e um almoço típico berbere.',
                        'overview' => '<p>A apenas 90 minutos de Marrakech, suba até a região do Parque Nacional do Toubkal com caminhada guiada e almoço panorâmico.</p>',
                        'highlights' => ['Caminhada guiada em Imlil e Aroumd', 'Almoço tradicional no terraço', 'Cooperativa feminina de óleo de argan'],
                        'included' => ['Transporte privado ida e volta', 'Guia de montanha local', 'Almoço berbere e chá de hortelã'],
                        'excluded' => ['Bebidas extras'],
                        'best_time_to_visit' => 'Todo o ano',
                        'expected_temperature' => '16°C – 24°C',
                        'quick_packing_tip' => 'Use tênis confortáveis com boa aderência para trilhas.',
                        'departure_info' => 'Saída às 09h00 de Marrakech, retorno por volta das 17h00.',
                    ],
                ],
                'itineraries' => [
                    1 => ['es' => ['title' => 'Marrakech – Asni – Valle de Imlil – Marrakech', 'description' => 'Ruta panorámica por el valle de Asni, caminata a las cascadas de Imlil, almuerzo berber y regreso.', 'overnight' => 'Regreso a Marrakech', 'meals' => 'Almuerzo'], 'de' => ['title' => 'Marrakesch – Asni – Imlil-Tal – Marrakesch', 'description' => 'Panoramafahrt durch das Asni-Tal, Wanderung zu den Imlil-Wasserfällen, Berber-Mittagessen und Rückfahrt.', 'overnight' => 'Rückkehr nach Marrakesch', 'meals' => 'Mittagessen'], 'it' => ['title' => 'Marrakech – Asni – Valle di Imlil – Marrakech', 'description' => 'Strada panoramica nella valle di Asni, camminata alle cascate di Imlil, pranzo tipico e rientro.', 'overnight' => 'Rientro a Marrakech', 'meals' => 'Pranzo'], 'pt' => ['title' => 'Marrakech – Asni – Vale de Imlil – Marrakech', 'description' => 'Estrada panorâmica pelo vale de Asni, trilha às cachoeiras de Imlil, almoço berbere e volta.', 'overnight' => 'Retorno a Marrakech', 'meals' => 'Almoço']],
                ],
                'faqs' => [
                    [
                        'es' => ['question' => '¿La caminata es apta para niños y personas mayores?', 'answer' => 'Sí, adaptamos completamente la duración y el ritmo del paseo a vuestra familia.'],
                        'de' => ['question' => 'Ist die Wanderung für Kinder und Senioren geeignet?', 'answer' => 'Ja, Tempo und Route werden zu 100% auf Ihre Familie und Wünsche abgestimmt.'],
                        'it' => ['question' => 'La passeggiata è adatta a bambini e famiglie?', 'answer' => 'Sì, il ritmo e il percorso vengono adattati al 100% alle vostre esigenze.'],
                        'pt' => ['question' => 'A caminhada é adequada para crianças e famílias?', 'answer' => 'Sim, o ritmo e o trajeto são 100% adaptados ao conforto do seu grupo.'],
                    ],
                ],
            ],
            '5-day-tangier-chefchaouen-fes-cultural-discovery' => [
                'translations' => [
                    'es' => [
                        'title' => 'Norte de Marruecos 5 Días: Tánger, Chefchaouen y Fez Imperial',
                        'subtitle' => 'Ideal al llegar en ferry desde España: costa atlántica, callejones azules y Fez.',
                        'overview' => '<p>Empieza en el puerto o aeropuerto de Tánger recorriendo el Rif hasta la perla azul Chefchaouen, las ruinas romanas de Volubilis y Fez.</p>',
                        'highlights' => ['Cabo Espartel y Cuevas de Hércules', '2 noches en Chefchaouen', 'Visita guiada por Fez el-Bali'],
                        'included' => ['Minivan privada de lujo', '4 noches en riads con desayuno', 'Guía oficial en Fez'],
                        'excluded' => ['Almuerzos y cenas'],
                        'best_time_to_visit' => 'Abril–Junio y Septiembre–Octubre',
                        'expected_temperature' => '19°C – 26°C',
                        'quick_packing_tip' => 'Lleva calzado cómodo para caminar por las calles empedradas de Chefchaouen.',
                        'departure_info' => 'Recepción directa en el puerto de Tánger Ville o aeropuerto.',
                    ],
                    'de' => [
                        'title' => '5-Tage Nordmarokko: Tanger, Chefchaouen & Königsstadt Fès',
                        'subtitle' => 'Ideal bei Fährankunft aus Spanien: Küste, blaue Gassen des Rif & Fès.',
                        'overview' => '<p>Starten Sie direkt am Hafen oder Flughafen von Tanger über die blaue Stadt Chefchaouen und das römische Volubilis bis nach Fès.</p>',
                        'highlights' => ['Cap Spartel & Herkulesgrotten', '2 Nächte in Chefchaouen', 'Geführte Altstadt-Tour in Fès'],
                        'included' => ['Privater Luxus-Minivan', '4 Nächte Boutique-Riads inkl. Frühstück', 'Lizenzierter Stadtführer in Fès'],
                        'excluded' => ['Mittag- & Abendessen'],
                        'best_time_to_visit' => 'April–Juni & September–Oktober',
                        'expected_temperature' => '19°C – 26°C',
                        'quick_packing_tip' => 'Bringen Sie eine Kamera mit ausreichend Speicher für Chefchaouens blaue Gassen mit!',
                        'departure_info' => 'Direktabholung am Fährhafen Tanger Ville oder Flughafen.',
                    ],
                    'it' => [
                        'title' => 'Marocco del Nord 5 Giorni: Tangeri, Chefchaouen e Fes Imperiale',
                        'subtitle' => 'Perfetto all’arrivo in traghetto dalla Spagna: costa del nord, vicoli blu e Fes.',
                        'overview' => '<p>Parti direttamente dal porto o aeroporto di Tangeri tra le montagne del Rif, Chefchaouen, Volubilis e l’antica medina di Fes.</p>',
                        'highlights' => ['Capo Spartel e Grotte di Ercole', '2 notti a Chefchaouen', 'Visita guidata a Fes el-Bali'],
                        'included' => ['Minivan privato di lusso', '4 notti in riad con colazione', 'Guida ufficiale a Fes'],
                        'excluded' => ['Pranzi e cene'],
                        'best_time_to_visit' => 'Aprile–Giugno e Settembre–Ottobre',
                        'expected_temperature' => '19°C – 26°C',
                        'quick_packing_tip' => 'Scarpe comode consigliate per i vicoli acciottolati di Chefchaouen.',
                        'departure_info' => 'Accoglienza diretta al porto di Tangeri Ville o aeroporto.',
                    ],
                    'pt' => [
                        'title' => 'Norte de Marrocos 5 Dias: Tânger, Chefchaouen e Fez Imperial',
                        'subtitle' => 'Ideal para quem chega de balsa da Espanha: charme costeiro, vielas azuis e Fez.',
                        'overview' => '<p>Comece direto no porto ou aeroporto de Tânger pelas montanhas do Rif até Chefchaouen, Volubilis e Fez.</p>',
                        'highlights' => ['Cabo Espartel e Grutas de Hércules', '2 noites em Chefchaouen', 'Visita guiada em Fez el-Bali'],
                        'included' => ['Minivan privada de luxo', '4 noites em riads com café da manhã', 'Guia oficial em Fez'],
                        'excluded' => ['Almoços e jantares'],
                        'best_time_to_visit' => 'Abril–Junho e Setembro–Outubro',
                        'expected_temperature' => '19°C – 26°C',
                        'quick_packing_tip' => 'Use calçado confortável para caminhar nas ladeiras de pedra de Chefchaouen.',
                        'departure_info' => 'Recepção direta no porto de Tânger Ville ou aeroporto.',
                    ],
                ],
                'itineraries' => [
                    1 => ['es' => ['title' => 'Tánger – Cabo Espartel – Chefchaouen', 'description' => 'Explora Cabo Espartel y sube hacia Chefchaouen.', 'overnight' => 'Riad Chefchaouen', 'meals' => 'Desayuno'], 'de' => ['title' => 'Tanger – Cap Spartel – Chefchaouen', 'description' => 'Besuch am Cap Spartel und Weiterfahrt nach Chefchaouen.', 'overnight' => 'Riad Chefchaouen', 'meals' => 'Frühstück'], 'it' => ['title' => 'Tangeri – Capo Spartel – Chefchaouen', 'description' => 'Visita a Capo Spartel e salita verso Chefchaouen.', 'overnight' => 'Riad Chefchaouen', 'meals' => 'Colazione'], 'pt' => ['title' => 'Tânger – Cabo Espartel – Chefchaouen', 'description' => 'Conheça o Cabo Espartel e siga até Chefchaouen.', 'overnight' => 'Riad Chefchaouen', 'meals' => 'Café']],
                    2 => ['es' => ['title' => 'Descubrimiento de Chefchaouen y Akchour', 'description' => 'Paseo matinal por la medina azul y visita opcional a las cascadas de Akchour.', 'overnight' => 'Riad Chefchaouen', 'meals' => 'Desayuno'], 'de' => ['title' => 'Chefchaouen & Akchour-Wasserfälle', 'description' => 'Spaziergang durch die blauen Gassen und optionaler Ausflug nach Akchour.', 'overnight' => 'Riad Chefchaouen', 'meals' => 'Frühstück'], 'it' => ['title' => 'Chefchaouen e Cascate di Akchour', 'description' => 'Mattinata fotografica nella medina blu e gita ad Akchour.', 'overnight' => 'Riad Chefchaouen', 'meals' => 'Colazione'], 'pt' => ['title' => 'Chefchaouen e Cascatas de Akchour', 'description' => 'Passeio pela medina azul e trilha opcional em Akchour.', 'overnight' => 'Riad Chefchaouen', 'meals' => 'Café']],
                    3 => ['es' => ['title' => 'Chefchaouen – Volubilis – Fez', 'description' => 'Recorre los mosaicos romanos de Volubilis antes de llegar a Fez.', 'overnight' => 'Riad Fez', 'meals' => 'Desayuno'], 'de' => ['title' => 'Chefchaouen – Volubilis – Fès', 'description' => 'Erkundung der römischen Mosaike in Volubilis und Weiterfahrt nach Fès.', 'overnight' => 'Riad Fès', 'meals' => 'Frühstück'], 'it' => ['title' => 'Chefchaouen – Volubilis – Fes', 'description' => 'Visita al sito romano di Volubilis prima di arrivare a Fes.', 'overnight' => 'Riad Fes', 'meals' => 'Colazione'], 'pt' => ['title' => 'Chefchaouen – Volubilis – Fez', 'description' => 'Explore os mosaicos romanos de Volubilis antes de chegar a Fez.', 'overnight' => 'Riad Fez', 'meals' => 'Café']],
                ],
                'faqs' => [
                    [
                        'es' => ['question' => '¿Recogen directamente en el ferry procedente de Tarifa?', 'answer' => 'Sí, nuestro conductor os esperará a la salida de la terminal del puerto de Tánger Ville con un cartel con vuestro nombre.'],
                        'de' => ['question' => 'Holen Sie Gäste direkt an der Fähre aus Tarifa ab?', 'answer' => 'Ja, unser Fahrer erwartet Sie direkt am Ausgang des Hafenterminals Tanger Ville mit einem Namensschild.'],
                        'it' => ['question' => 'Effettuate il ritiro diretto al traghetto proveniente da Tarifa?', 'answer' => 'Sì, il nostro autista vi attenderà all’uscita del terminal del porto di Tangeri Ville.'],
                        'pt' => ['question' => 'Vocês buscam diretamente no terminal de balsa de Tarifa?', 'answer' => 'Sim, nosso motorista aguarda você na saída do terminal do porto de Tânger Ville com placa identificada.'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Blog post translations for es, de, it, pt keyed by post slug.
     *
     * @return array<string, array<string, array<string, string>>>
     */
    public static function blogExtraLocales(): array
    {
        return [
            'best-time-to-visit-morocco-and-sahara-desert' => [
                'es' => ['title' => 'Mejor Época para Visitar Marruecos y el Sahara: Guía Mes a Mes', 'excerpt' => 'Descubre cuándo reservar tu ruta en camello por el Sahara o tu escapada a Marrakech.', 'category_name' => 'Guías de Planificación', 'content' => '<p>La <strong>primavera (marzo–mayo)</strong> y el <strong>otoño (septiembre–noviembre)</strong> ofrecen temperaturas ideales entre Marrakech, el Atlas y las dunas de Merzouga.</p>'],
                'de' => ['title' => 'Beste Reisezeit für Marokko & die Sahara: Monats-Guide', 'excerpt' => 'Wann lohnt sich der Kamelritt in Merzouga oder ein Städtetrip nach Marrakesch am meisten?', 'category_name' => 'Reiseplanung', 'content' => '<p>Der <strong>Frühling (März–Mai)</strong> und der <strong>Herbst (September–November)</strong> bieten angenehme Wärme ohne extreme Sommerhitze in der Wüste.</p>'],
                'it' => ['title' => 'Periodo Migliore per Visitare il Marocco e il Sahara', 'excerpt' => 'Scopri mese per mese il clima ideale tra Marrakech, Atlante e dune di Merzouga.', 'category_name' => 'Guide Pratiche', 'content' => '<p>La <strong>primavera (marzo–maggio)</strong> e l’<strong>autunno (settembre–novembre)</strong> offrono temperature perfette per esplorare sia le città imperiali che il deserto.</p>'],
                'pt' => ['title' => 'Melhor Época para Visitar Marrocos e o Deserto do Saara', 'excerpt' => 'Veja mês a mês o clima ideal entre Marrakech, Montanhas do Atlas e Merzouga.', 'category_name' => 'Guias de Viagem', 'content' => '<p>A <strong>primavera (março–maio)</strong> e o <strong>outono (setembro–novembro)</strong> garantem dias ensolarados e temperaturas agradáveis por todo o país.</p>'],
            ],
            'what-to-pack-for-a-morocco-desert-tour' => [
                'es' => ['title' => 'Qué Llevar en la Maleta para un Tour al Desierto de Marruecos', 'excerpt' => 'Lista práctica para estar cómodo en medinas históricas y noches estrelladas del Sahara.', 'category_name' => 'Consejos de Equipaje', 'content' => '<p>Vístete por capas: algodón fresco durante el día y un polar ligero para disfrutar del cielo nocturno en Erg Chebbi.</p>'],
                'de' => ['title' => 'Packliste für Ihre Marokko-Wüstentour (Checkliste)', 'excerpt' => 'Was gehört ins Gepäck für lebendige Medinas und klare Nächte in der Sahara?', 'category_name' => 'Pack-Tipps', 'content' => '<p>Das Zwiebelprinzip ist ideal: luftige Baumwolle tagsüber und eine Fleecejacke für den Sternenhimmel über den Dünen.</p>'],
                'it' => ['title' => 'Cosa Mettere in Valigia per un Tour nel Deserto del Marocco', 'excerpt' => 'La lista essenziale per vivere al meglio sia le medine che le notti nel Sahara.', 'category_name' => 'Consigli Valigia', 'content' => '<p>Abbigliamento a strati: tessuti leggeri di giorno e una giacca calda per ammirare le stelle a Erg Chebbi.</p>'],
                'pt' => ['title' => 'O Que Levar na Mala para um Passeio no Deserto de Marrocos', 'excerpt' => 'Checklist completo para aproveitar medinas movimentadas e noites frescas no Saara.', 'category_name' => 'Dicas de Bagagem', 'content' => '<p>Aposte em camadas leves de algodão durante o dia e um casaco aconchegante para contemplar as estrelas em Erg Chebbi.</p>'],
            ],
            'marrakech-vs-fes-which-imperial-city-should-you-start-from' => [
                'es' => ['title' => 'Marrakech vs. Fez: ¿Desde Qué Ciudad Imperial Empezar Tu Ruta?', 'excerpt' => 'Compara vuelos, ambiente y distancias hacia el desierto para elegir tu punto de inicio.', 'category_name' => 'Destinos', 'content' => '<p>Marrakech destaca por sus riads sofisticados y acceso directo al Alto Atlas, mientras que Fez enamora por su autenticidad artesanal intacta.</p>'],
                'de' => ['title' => 'Marrakesch vs. Fès: Wo Sollte Ihre Marokko-Tour Starten?', 'excerpt' => 'Flugverbindungen, Atmosphäre und Routen in die Sahara im direkten Vergleich.', 'category_name' => 'Reiseziele', 'content' => '<p>Marrakesch punktet mit stilvollen Riads und direktem Zugang zum Hohen Atlas, während Fès als älteste mittelalterliche Medina fasziniert.</p>'],
                'it' => ['title' => 'Marrakech o Fes: Da Quale Città Imperiale Iniziare il Viaggio?', 'excerpt' => 'Confronto tra collegamenti aerei, atmosfera e tempi di guida verso il Sahara.', 'category_name' => 'Destinazioni', 'content' => '<p>Marrakech conquista con i suoi riad raffinati e la vicinanza all’Alto Atlante, mentre Fes incanta con la sua anima medievale autentica.</p>'],
                'pt' => ['title' => 'Marrakech ou Fez: Por Qual Cidade Imperial Começar a Viagem?', 'excerpt' => 'Compare voos, atmosfera e rotas até o deserto do Saara para escolher seu ponto de partida.', 'category_name' => 'Destinos', 'content' => '<p>Marrakech atrai por seus riads elegantes e acesso rápido ao Alto Atlas, enquanto Fez fascina pela herança medieval preservada.</p>'],
            ],
        ];
    }
}
